<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Glamour Salon</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body{
            background:#fff7fb;
        }

        .navbar-brand{
            font-weight:bold;
            color:#d63384 !important;
        }

        .active-link{
            font-weight:600;
            color:#d63384 !important;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            ✨ Glamour Salon
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active-link' : '' }}"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services.*') ? 'active-link' : '' }}"
                       href="{{ route('services.index') }}">
                        Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active-link' : '' }}"
                       href="{{ route('appointments.index') }}">
                        Appointments
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active-link' : '' }}"
                       href="{{ route('payments.index') }}">
                        Payments
                    </a>
                </li>

            </ul>

            <!-- RIGHT SIDE -->
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item me-3">
                    <span class="text-muted">
                        Hello, <strong>{{ Auth::user()->name }}</strong>
                    </span>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm">
                            Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- PAGE CONTENT -->
<main class="container py-4">
    {{ $slot }}
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>