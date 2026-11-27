<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Laravel POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title">Laravel POS Home</h1>
            @include('partials.nav')
        </header>

        <div class="card">
            <h2>Welcome to Laravel POS</h2>

            <img src="{{ asset('images/hi.gif') }}"
                alt="Welcome GIF"
                class="home-gif">

            <p class="home-content">
                Welcome to our Laravel Point-of-Sale management system.
                This application organizes customer and user account records
                through Laravel routes, controllers, views, validation, and
                database operations.
            </p>

            <p class="home-content">
                Use the navigation above to learn about the project or manage
                the available records.
            </p>
        </div>
    </div>

    <footer>
        &copy; 2026 Chi | Chiriemie Keith G. Rimando | TC37
    </footer>
</body>

</html>