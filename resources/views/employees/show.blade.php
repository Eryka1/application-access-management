@extends('layouts.main')

@section('content')

<h1>Employee Details</h1>

<p class="text-muted">
    View information about the selected employee.
</p>

<div class="card">

    {{-- Display the employee's name in the card header --}}
    <div class="card-header">
        <h4 class="mb-0">{{ $employee->name }}</h4>
    </div>

    <div class="card-body">

        {{-- Display the selected employee's information --}}
        <table class="table table-bordered">

            <tr>
                <th>Employee ID</th>
                <td>{{ $employee->id }}</td>
            </tr>

            <tr>
                <th>Full Name</th>
                <td>{{ $employee->name }}</td>
            </tr>

            <tr>
                <th>Email Address</th>
                <td>{{ $employee->email }}</td>
            </tr>

            <tr>
                <th>Department</th>
                <td>{{ $employee->department }}</td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <!-- if phone number exists display it, 
                        if phone number null, display 'Not Provided' -->
                <td>{{ $employee->phone ?? 'Not provided' }}</td>
            </tr>

            <tr>
                <th>Employment Date</th>
                <td>{{ $employee->employment_date }}</td>
            </tr>

        </table>

        {{-- Return to the Employees list --}}
        <a href="{{ route('employees.index') }}"
           class="btn btn-secondary">
            Back to Employees
        </a>

    </div>
</div>

@endsection