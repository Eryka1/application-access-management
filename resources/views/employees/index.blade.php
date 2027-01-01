
@extends('layouts.main')

@section('content')

    <h1>Employees</h1>

    <p class="text-muted">
        Manage employees within the organisation.
    </p>

    <a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">
        + Add Employee
    </a>
    {{-- Check whether any employees exist --}}
    @if ($employees->count() > 0)

        <table class="table table-bordered table-striped bg-white">

            {{-- Table headings --}}
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Phone</th>
                    <th>Employment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            {{-- Table records --}}
            <tbody>

                {{-- Loop through every employee --}}
                @foreach ($employees as $employee)

                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->department }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td>{{ $employee->employment_date }}</td>
                        
                        {{-- Actions for the selected employee --}}
                        <td>

                            {{-- View selected employee --}}
                            <a href="{{ route('employees.show', $employee->id) }}"
                                class="btn btn-info btn-sm">
                                View
                            </a>

                            {{-- Edit selected employee --}}
                            <a href="{{ route('employees.edit', $employee->id) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            {{-- Delete selected employee --}}
                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this employee? All associated access assignments will also be deleted.');">

                                {{-- Protects the form against CSRF attacks --}}
                                @csrf

                                {{-- Method Spoofing - Treats the request as DELETE --}}
                                @method('DELETE')

                                {{-- Submits the delete request --}}
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div class="alert alert-info">
            No employees found.
        </div>

    @endif

@endsection