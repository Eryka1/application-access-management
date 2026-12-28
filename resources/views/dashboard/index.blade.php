@extends('layouts.main')
{{-- @extends -> displays nav bar created in layouts(folder) main.blade.php (php file) --}}

{{-- Starts the content that does inside @yeild('content') --}}
@section('content')

    <h1>Dashboard</h1>

    <p class="text-muted">
        Welcome to the Application Access Manager.
    </p>

    <div class="row">

        <!-- Employees Card -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Employees</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <!-- Applications Card -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Applications</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <!-- Active Access Card -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Active Access</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <!-- Inactive Access Card -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Inactive Access</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

    </div>

@endsection
{{-- ends content section --}}
