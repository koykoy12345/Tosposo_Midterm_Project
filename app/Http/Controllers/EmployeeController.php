<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource (Dashboard page).
     */
    public function index()
    {
        // Fetch all employees with their department (eager loading)
        $employees = Employee::with('department')->latest()->get();

        // Fetch departments for the dropdown list in the 'Add New Record Form'
        $departments = Department::all(['id', 'name']);

        // Stats Card Data
        $totalEmployees = Employee::count(); // Dynamic Card 1
        $totalDepartments = Department::count(); // Dynamic Card 2
        // Static/Dynamic Card 3 (Example: Average Salary)
        $avgSalary = Employee::avg('salary');
        $avgSalaryFormatted = '$' . number_format($avgSalary, 0);

        return view('dashboard', compact(
            'employees', 'departments', 
            'totalEmployees', 'totalDepartments', 'avgSalaryFormatted'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        Employee::create($validated);

        return redirect()->route('dashboard')
                         ->with('success', 'Employee added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            // Ignore unique rule for the current record
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $employee->update($validated);

        return redirect()->route('dashboard')
                         ->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        
        return redirect()->route('dashboard')
                         ->with('success', 'Employee deleted successfully!');
    }
}