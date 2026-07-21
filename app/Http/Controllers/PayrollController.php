<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = \App\Models\Payroll::with('employee.user')
            ->latest()
            ->paginate(15);
            
        return view('payroll.index', compact('payrolls'));
    }

    public function create()
    {
        return view('payroll.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m', // Input type="month" gives YYYY-MM
        ]);
        
        $month = $request->month;
        list($year, $monthNum) = explode('-', $month);
        
        $employees = \App\Models\Employee::with('salaryStructure')->whereHas('salaryStructure')->get();
        
        $count = 0;
        
        foreach ($employees as $employee) {
            // Check if payroll already exists for this month
            $exists = \App\Models\Payroll::where('employee_id', $employee->id)
                ->where('month', $month)
                ->exists();
                
            if ($exists) continue;
            
            // Basic Calculation Logic (Can be enhanced)
            $structure = $employee->salaryStructure;
            $daysInMonth = \Carbon\Carbon::createFromDate($year, $monthNum)->daysInMonth;
            
            // Attendance Calculation (Simplified: Count Present + Approved Leave)
            // Real app would sum hours or check shift duration
            $presentDays = $employee->attendanceLogs()
                ->whereYear('date', $year)
                ->whereMonth('date', $monthNum)
                ->whereIn('status', ['present', 'late', 'half_day'])
                ->count();
                
            // In a real scenario, fetch APPROVED LEAVES and add to presentDays
            $leaveDays = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function($q) use ($year, $monthNum) {
                    $q->whereYear('start_date', $year)->whereMonth('start_date', $monthNum);
                })
                ->sum('days_count');

            // Effective days for calculation (Max capped at daysInMonth)
            $payableDays = min($daysInMonth, $presentDays + $leaveDays); 
            
            // For this MVP, we will assume full salary if no attendance data (to make it easy to test)
            // OR strictly proportional. Let's do Proportional but defaulting to Full if 0 attendance (for demo purposes if user hasn't clocked in)
            // Actually, strictly proportional is safer for "Payroll System" expectations.
            // But usually for new installs, we want to see numbers. Let's assume 22 working days if no data? 
            // Better: Strict Calculation. If 0 attendance, 0 salary.
            
            // Calculate Per Day Salary
            $totalFixed = $structure->total; // Attribute we added
            $perDay = $totalFixed / $daysInMonth;
            
            $netSalary = $perDay * $payableDays;
            
            \App\Models\Payroll::create([
                'employee_id' => $employee->id,
                'month' => $month,
                'basic_salary' => $structure->basic_salary,
                'total_allowances' => $structure->allowances + $structure->hra,
                'total_deductions' => $structure->deductions, // Fixed deduction, maybe also proportional? kept fixed for now.
                'net_salary' => round($netSalary, 2),
                'status' => 'generated',
            ]);
            
            $count++;
        }

        return redirect()->route('payroll.index')->with('success', "Payroll generated for $count employees.");
    }

    public function show($id)
    {
        $payroll = \App\Models\Payroll::with(['employee.user', 'employee.designation', 'employee.department'])->findOrFail($id);
        return view('payroll.show', compact('payroll'));
    }
}
