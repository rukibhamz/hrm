<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $employee = $user->employee;
        
        if (!$employee) {
            // If admin/manager, redirect to report instead of dashboard
            if ($user->can('view_attendance') || $user->hasRole('admin') || $user->hasRole('super-admin') || $user->id === 1) { // Fallback for MVP
                return redirect()->route('attendance.report');
            }
            return redirect()->route('dashboard')->with('error', 'No employee profile linked to this account.');
        }

        $todayLog = \App\Models\AttendanceLog::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d'))
            ->first();

        $logs = \App\Models\AttendanceLog::where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);

        return view('attendance.index', compact('todayLog', 'logs', 'employee'));
    }

    public function clockIn()
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        // Check if already clocked in
        $exists = \App\Models\AttendanceLog::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d'))
            ->exists();

        if ($exists) {
            return back()->with('error', 'Already clocked in for today.');
        }

        \App\Models\AttendanceLog::create([
            'employee_id' => $employee->id,
            'date' => now()->format('Y-m-d'),
            'clock_in' => now(),
            'status' => 'present',
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Clocked in successfully!');
    }

    public function clockOut()
    {
        $employee = auth()->user()->employee;
        
        $log = \App\Models\AttendanceLog::where('employee_id', $employee->id)
            ->where('date', now()->format('Y-m-d'))
            ->first();

        if (!$log) {
            return back()->with('error', 'You have not clocked in yet.');
        }

        $log->update([
            'clock_out' => now(),
        ]);

        return back()->with('success', 'Clocked out successfully!');
    }

    public function report()
    {
        $user = auth()->user();
        $employee = $user->employee;
        
        $isAdmin = $user->can('view_attendance') || $user->hasRole('admin') || $user->hasRole('super-admin') || $user->id === 1;

        if (!$employee && !$isAdmin) {
            return redirect()->route('dashboard')->with('error', 'No employee profile linked.');
        }

        $query = \App\Models\AttendanceLog::with('employee.user');
        
        if ($employee && !$isAdmin) {
            $query->where('employee_id', $employee->id);
        }

        // If admin, maybe filter by month?
        // Month filter (default to current month)
        // $month = request('month', now()->format('Y-m'));

        $logs = $query->latest('date')->paginate(15);

        // Calculate Stats (Scoped to query)
        $presentCount = $query->clone()->where('status', 'present')->count();
        $lateCount = $query->clone()->where('status', 'late')->count();
        $absentCount = $query->clone()->where('status', 'absent')->count();
        
        // Simple Total Hours Calculation
        $totalMinutes = $query->clone()->get()->reduce(function ($carry, $log) {
            if ($log->clock_in && $log->clock_out) {
                return $carry + $log->clock_in->diffInMinutes($log->clock_out);
            }
            return $carry;
        }, 0);

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        $totalHours = sprintf('%02d:%02d', $hours, $minutes);

        return view('attendance.report', compact('logs', 'presentCount', 'lateCount', 'absentCount', 'totalHours', 'isAdmin'));
    }
}
