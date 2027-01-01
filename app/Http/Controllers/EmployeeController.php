<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Display all employees
    public function index()
    {
        $employees = Employee::all();

        return view('employees.index', compact('employees'));
    }


    // Display Add Employee form
    public function create()
    {
        return view('employees.create');
    }


    // STORE - Validate and save a new employee
    // Request -> contains info submitted through Add Employee Form
    public function store(Request $request)
    {
        // Server-side validation
        // Checks the submitted data before saving it to the database
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:employees,email',
            'department' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'employment_date' => 'required|date',
        ]);


        // Validated employee details are saved to the database
        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully');
    }


    // SHOW - Display a specific employee
    public function show($id)
    {   
        // return a 404 error if emplyee not found
        $employee = Employee::findOrFail($id);

        return view('employees.show', compact('employee'));
    }
    
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.edit', compact('employee'));
    }

    // will be recieving form data (updated data)
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);


        // Server-side validation
        $validated = $request->validate([
            'name' => 'required|string|max:100',                /*excludes the emplpyee currently being edited*/
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'department' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'employment_date' => 'required|date',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }   

    // delete - Remove an existing employee
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }


}