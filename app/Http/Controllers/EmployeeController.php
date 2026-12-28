<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Display all employees
    public function index()
    {
        // retrieve from database (through model)
        $employees = Employee::all();

        // pass employees to index view (to display to user)
        return view('employees.index', compact('employees'));
    }

    // Display Add employee form
    public function create()
    {
        return view('employees.create');
    }

    // Validate and Save a new employee
    // Request -> contains info submitted though Add Employee Form
    public function store(Request $request)
    {
        // server-side validation
        $validated = $request->validated([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:225|unique:employee,email',
            'department' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'employment_date' => 'required|date',
        ]);

        // validated employees are saved to database
        Employee::create($validated);

        // Redirect to employee list (index) + success message
        return redirect()->route('employees.index')
            ->with('success', 'Employee addedd successfully');
    }


}
