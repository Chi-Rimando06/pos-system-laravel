<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Laravel POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title">About TFA8 Laravel POS</h1>
            @include('partials.nav')
        </header>

        <div class="card">
            <h2>Technical Formative Assessment 8</h2>

            <p>
                This Laravel POS application extends the previous POS system
                with full CRUD operations, authentication, protected routes,
                profile management, form validation, and avatar uploads.
            </p>

            <h3>TFA8 Features</h3>

            <ul>
                <li>User registration and login using Laravel Breeze</li>
                <li>Protected dashboard, customer, and user routes</li>
                <li>Customer and user account management</li>
                <li>Validation with preserved input and error messages</li>
                <li>Unique username validation</li>
                <li>Avatar upload and storage</li>
                <li>Profile and password management</li>
            </ul>

            <h3>Application Purpose</h3>

            <p>
                The system demonstrates how Laravel authentication, routing,
                controllers, Eloquent models, migrations, storage, and Blade
                views work together in a database-driven application.
            </p>
        </div>
    </div>

    <footer>
        &copy; 2026 Chi | Chiriemie Keith G. Rimando | TC37
    </footer>
</body>

</html>