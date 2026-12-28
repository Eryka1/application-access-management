{{-- Shared across all pages
    Nav Bar, Bootstrap refrences and page structure --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Access Manager</title>

    {{-- Bootstrap CSS - Retrieves from public folder--}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    {{-- Shared Navigation Bar --}}
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">Application Access Manager</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/employees">Employees</a></li>
                    <li class="nav-item"><a class="nav-link" href="/applications">Applications</a></li>
                    <li class="nav-item"><a class="nav-link" href="/access-assignments">Access Management</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">

        {{-- Reusable success and error alerts (flash messages)--}}
        @include('partials.alerts')

        {{-- Every page will inherit same master layout but provide its own content --}}
        {{-- Individual page content --}}
        @yield('content')

    </main>
    {{-- For the Nav bar button to work --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>