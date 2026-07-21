<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = \App\Models\Employee::with(['department', 'designation'])->latest()->get();
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = \App\Models\Department::all();
        $designations = \App\Models\Designation::all();
        return view('employees.create', compact('departments', 'designations'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|unique:employees',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:employees',
            'phone' => 'nullable',
            'date_of_joining' => 'required|date',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'salary' => 'nullable|numeric',
            'status' => 'required|in:active,inactive,terminated',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable',
        ]);

        \App\Models\Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'designation', 'documents', 'salaryStructure']);
        return view('employees.show', compact('employee'));
    }

    public function uploadDocument(\Illuminate\Http\Request $request, Employee $employee)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240', // 10MB
        ]);

        $file = $request->file('document');
        $path = $file->store('documents/' . $employee->id, 'public');

        $employee->documents()->create([
            'title' => $request->title,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function deleteDocument($id)
    {
        $document = \App\Models\EmployeeDocument::findOrFail($id);
        
        // Security check: Ensure the user can delete this document (simplified for now)
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($document->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }

    public function updateSalary(\Illuminate\Http\Request $request, Employee $employee)
    {
        $request->validate([
            'basic_salary' => 'required|numeric|min:0',
            'hra' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
        ]);

        $employee->salaryStructure()->updateOrCreate(
            ['employee_id' => $employee->id],
            [
                'basic_salary' => $request->basic_salary,
                'hra' => $request->hra ?? 0,
                'allowances' => $request->allowances ?? 0,
                'deductions' => $request->deductions ?? 0,
            ]
        );

        return back()->with('success', 'Salary structure updated successfully.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
