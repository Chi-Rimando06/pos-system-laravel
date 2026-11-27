<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Accounts</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="container">
        <header>
            <h1 class="page-title">User Accounts</h1>
            @include('partials.nav')
        </header>

        <div class="card">
            <h2>System Users List</h2>
            <a href="{{ route('users.create') }}">Add User</a>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <img
                                src="{{ $user->avatar
                                    ? asset('storage/' . $user->avatar)
                                    : asset('images/avatar.jpg') }}"
                                alt="{{ $user->full_name }} avatar"
                                width="60"
                                height="60"
                                style="object-fit: cover; border-radius: 50%;">
                        </td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->full_name }}</td>
                        <td>
                            <a href="{{ route('users.edit', $user) }}">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        &copy; 2026 Chi | Chiriemie Keith G. Rimando | TC37
    </footer>

</body>

</html>