{{-- Inherits the master Blade layout --}}
@extends('layouts.main')

@section('content')

    <h1>Add Employee</h1>
    <p class="text-muted">Enter the details of the new employee.</p>

    <div class="card">
        <div class="card-body">

            {{-- Sends the submitted data (Employee Form) to the store() controller method --}}
            <form action="{{ route('employees.store') }}" method="POST">

                {{--
                    Cross-Site Request Forgery (CSRF)
                    - Laravel generates a security token
                    - Associated with the user's session
                    - Laravel verifies the token when the form is submitted
                    - If missing or invalid, a 419 error is normally returned
                --}}
                @csrf

                {{-- Include reusable employee form fields --}}
                @include('employees.form')

                <button type="submit" class="btn btn-primary">
                    Save Employee
                </button>

                {{-- Returns to the Employees list without saving --}}
                <a href="{{ route('employees.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection