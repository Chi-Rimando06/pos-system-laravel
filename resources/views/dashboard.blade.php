<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laravel POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title">POS System Dashboard</h1>
            @include('partials.nav')
        </header>

        @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
        @endif

        <div class="card dashboard-card">
            <h2>Welcome to the POS Management Dashboard</h2>

            <p>
                Use this dashboard as the central starting point for managing
                customer and user records in the Laravel POS application.
            </p>

            <div class="dashboard-grid">
                <div>
                    <h3>Customer Management</h3>
                    <p>View, create, and edit customer information.</p>
                    <a href="{{ route('customers.index') }}">
                        Open Customers
                    </a>
                </div>

                <div>
                    <h3>User Management</h3>
                    <p>Manage usernames, names, and avatar images.</p>
                    <a href="{{ route('users.index') }}">
                        Open Users
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2026 Chi | Chiriemie Keith G. Rimando | TC37
    </footer>
</body>

</html>