<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource (Dashboard page).
     */
    public function index(Request $request)
    {

        $query = Employee::with('department');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            
            $query->where(function($q) use ($searchTerm) {
                $q->where('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }
        // Fetch all employees with their department (eager loading)
        $employees = $query->latest()->get();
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
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

         if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('employee-photos', 'public');
            $validated['photo'] = $photoPath;
        }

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
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);


         if ($request->hasFile('photo')) {
             if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $photoPath = $request->file('photo')->store('student-photos', 'public');
            $validated['photo'] = $photoPath;
        }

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
        return redirect()->route('dashboard')->with('success', 'Employee successfully moved to trash.');
    }

    public function trash()
    {
        $employees = Employee::onlyTrashed()->with('department')->latest('deleted_at')->get();
        $departments = Department::all();

        return view('trash', compact('employees', 'departments'));
    }

    public function restore($id)
    {
        $employee = Employee::withTrashed()->findOrFail($id);
        $employee->restore();

        return redirect()->route('employees.trash')->with('success', 'Employee restored successfully.');
    }

    public function forceDelete($id)
    {
        $employee = Employee::withTrashed()->findOrFail($id);

        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->forceDelete();

        return redirect()->route('employees.trash')->with('success', 'Employee permanently deleted.');
    }

    public function export(Request $request)
    {
        // 1. Fetch Employees with Department
        $query = Employee::with('department');

        // 2. Apply Search Filters (Same logic as Index)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        // 3. Apply Department Filter
        if ($request->filled('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->latest()->get();

        $filename = 'employees_export_' . date('Y-m-d_His') . '.pdf';

        // 4. Build HTML
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Employees Export</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .container {
                    width: 100%;
                    margin: 0 auto;
                    background-color: white;
                    padding: 20px;
                }
                h1 {
                    color: #333;
                    text-align: center;
                    margin-bottom: 10px;
                }
                .export-info {
                    text-align: center;
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                    font-size: 12px; /* Smaller font for more columns */
                }
                th {
                    background-color: #4472C4;
                    color: white;
                    padding: 10px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #2e5c9a;
                }
                td {
                    padding: 8px;
                    border: 1px solid #ddd;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                .footer {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: #f0f0f0;
                    text-align: center;
                    font-weight: bold;
                    color: #333;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Employees Export Report</h1>
                <div class="export-info">
                    Exported on: ' . date('F d, Y \a\t h:i A') . '<br>
                    Total Records: ' . $employees->count() . '
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Position</th>
                            <th>Salary</th>
                            <th>Department</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>';

                $number = 1;
                foreach ($employees as $employee) {
                    $html .= '<tr>
                    <td>' . $number++ . '</td>
                    <td>' . htmlspecialchars($employee->first_name . ' ' . $employee->last_name) . '</td>
                    <td>' . htmlspecialchars($employee->email) . '</td>
                    <td>' . htmlspecialchars($employee->position) . '</td>
                    <td>$' . number_format($employee->salary, 2) . '</td>
                    <td>' . htmlspecialchars($employee->department ? $employee->department->name : 'Unassigned') . '</td>
                    <td>' . $employee->created_at->format('Y-m-d') . '</td>
                </tr>';
                }

                $html .= '</tbody>
                </table>

                <div class="footer">
                    Total Employees: ' . $employees->count() . '
                </div>
            </div>
        </body>
        </html>';

        // 5. Generate PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // Landscape to fit columns
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}