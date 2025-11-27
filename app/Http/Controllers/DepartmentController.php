<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource (Departments management page).
     */
    public function index()
    {
        // Eager load the employee count for the required feature: "Show count of related items"
        $departments = Department::withCount('employees')->latest()->get();
        return view('departments', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
        ]);

        Department::create($validated);

        return redirect()->route('departments')
                         ->with('success', 'Department created successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            // Ignore unique rule for the current record
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'description' => 'nullable|string',
        ]);

        $department->update($validated);

        return redirect()->route('departments')
                         ->with('success', 'Department updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        // Due to the onDelete('set null') in the migration, 
        // employees linked to this department will have their department_id set to null.
        $department->delete();

        return redirect()->route('departments')
                         ->with('success', 'Department deleted successfully!');
    }
}