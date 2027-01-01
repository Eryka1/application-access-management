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
                    <!-- old() retrieves previously submitted form data 
                            when laravel redirects the user back to the form, 
                                usually after failed validation -->
                <input type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       maxlength="100"
                       required>

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address *</label>

                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       maxlength="255"
                       required>

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Department -->
            <div class="form-group">
                <label for="department">Department *</label>

                <input type="text"
                       class="form-control @error('department') is-invalid @enderror"
                       id="department"
                       name="department"
                       value="{{ old('department') }}"
                       maxlength="100"
                       required>

                @error('department')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number</label>

                <input type="tel"
                       class="form-control @error('phone') is-invalid @enderror"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       maxlength="20">
                       

                @error('phone')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Employment Date -->
            <div class="form-group">
                <label for="employment_date">
                    Employment Date *
                </label>

                <input type="date"
                       class="form-control @error('employment_date') is-invalid @enderror"
                       id="employment_date"
                       name="employment_date"
                       value="{{ old('employment_date') }}"
                       required>

                @error('employment_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Save Employee
            </button>

            <a href="{{ route('employees.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>
@endsection