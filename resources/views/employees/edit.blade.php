{{-- Inherits the master Blade layout --}}
@extends('layouts.main')

@section('content')

    <h1>Edit Employee</h1>
    <p class="text-muted">Update the details of the selected employee.</p>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('employees.update', $employee->id) }}"
                method="POST">

                @csrf

                {{-- Method Spoofing --}}
                @method('PUT')

                {{-- Include reusable employee form fields --}}
                @include('employees.form')

                <button type="submit" class="btn btn-primary">
                    Update Employee
                </button>

                <a href="{{ route('employees.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection