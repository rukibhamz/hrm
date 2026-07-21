<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            // If admin, redirect to approvals
            if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('super-admin') || auth()->id() === 1) {
                return redirect()->route('leave.approvals');
            }
            return redirect()->route('dashboard')->with('error', 'No employee profile linked.');
        }

        $requests = \App\Models\LeaveRequest::with('leaveType')
            ->where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);
            
        // Mock Balances for MVP
        $balances = \App\Models\LeaveType::where('is_active', true)->get()->map(function($type) use ($employee) {
            $used = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                ->where('leave_type_id', $type->id)
                ->where('status', 'approved')
                ->sum('days_count');
                
            return [
                'name' => $type->name,
                'total' => $type->days_allowed,
                'used' => $used,
                'remaining' => $type->days_allowed - $used
            ];
        });

        return view('leave.index', compact('requests', 'balances'));
    }

    public function create()
    {
        $types = \App\Models\LeaveType::where('is_active', true)->get();
        return view('leave.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:500',
        ]);

        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return back()->with('error', 'No employee profile linked.');
        }

        $start = \Carbon\Carbon::parse($request->start_date);
        $end = \Carbon\Carbon::parse($request->end_date);
        $days = $start->diffInDays($end) + 1; // Inclusive

        \App\Models\LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days_count' => $days,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);


        return redirect()->route('leave.index')->with('success', 'Leave request submitted successfully.');
    }

    // Admin / Manager Methods
    public function approvals()
    {
        // In a real app, check permissions here
        $pendingRequests = \App\Models\LeaveRequest::with(['employee.user', 'leaveType'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('leave.approvals', compact('pendingRequests'));
    }

    public function approve($id)
    {
        $request = \App\Models\LeaveRequest::findOrFail($id);
        $request->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Leave request approved.');
    }

    public function reject(Request $request, $id)
    {
        $leaveRequest = \App\Models\LeaveRequest::findOrFail($id);
        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->reason,
        ]);

        return back()->with('success', 'Leave request rejected.');
    }
}
