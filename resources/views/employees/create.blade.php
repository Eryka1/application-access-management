@extends('layouts.main')

@section('content')
<h1>Add Employee</h1>

<p class="text-muted">
    Enter the details of the new employee.
</p>

<div class="card">
    <div class="card-body">

        <form action="{{ route('employees.store') }}" method="POST">

            @csrf 
            {{-- 
            cross site request forgery 
            - Laravel generates security token 
            - associated with user's session
            - Laravel verifies token when form is submitted
            - If token is missing/invalid, 419 Page Expired Error is returned 
            --}}

            <!-- Employee Name -->
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text"
                       class="form-control"
                       id="name"
                       name="name"
                       maxlength="100"
                       required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       required>
            </div>

            <!-- Department -->
            <div class="form-group">
                <label for="department">Department *</label>
                <input type="text"
                       class="form-control"
                       id="department"
                       name="department"
                       maxlength="100"
                       required>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel"
                       class="form-control"
                       id="phone"
                       name="phone"
                       maxlength="20">
            </div>

            <!-- Employment Date -->
            <div class="form-group">
                <label for="employment_date">
                    Employment Date *
                </label>
                <input type="date"
                       class="form-control"
                       id="employment_date"
                       name="employment_date"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Employee
            </button>

            <a href="/employees" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>
@endsection