<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel POS') }}</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .app-nav {
            width: 100%;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: #fffaf8;
            border-bottom: 3px solid #98244d;
            box-sizing: border-box;
        }

        .nav-left,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .app-nav a {
            color: #98244d;
            font-weight: bold;
            text-decoration: none;
        }

        .app-nav a:hover {
            text-decoration: underline;
        }

        .brand {
            font-size: 22px;
            margin-right: 15px;
        }

        .user-name {
            color: #98244d;
            font-weight: bold;
        }

        .logout-button {
            padding: 9px 14px;
            color: white;
            background: #98244d;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-button:hover {
            background: #7d1d3f;
        }

        .page-header {
            max-width: 1100px;
            margin: 35px auto 15px;
            padding: 0 25px;
            color: #98244d;
        }

        .page-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 25px 50px;
            box-sizing: border-box;
        }

        .dashboard-message {
            padding: 25px;
            background: #fffaf8;
            border-radius: 16px;
            box-shadow: 7px 7px 0 #98244d;
            color: #98244d;
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .app-nav {
                padding: 15px;
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-left,
            .nav-right {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    @include('layouts.navigation')

    @isset($header)
        <header class="page-header">
            {{ $header }}
        </header>
    @endisset

    <main class="page-content">
        {{ $slot }}
    </main>
</body>
</html>