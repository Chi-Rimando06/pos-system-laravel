<nav class="app-nav">
    <div class="nav-left">
        <a href="{{ route('dashboard') }}" class="brand">
            Laravel POS
        </a>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('users.index') }}">Users</a>
    </div>

    <div class="nav-right">
        <span class="user-name">
            {{ Auth::user()->name ?? Auth::user()->full_name ?? Auth::user()->username }}
        </span>

        <a href="{{ route('profile.edit') }}">Profile</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Log Out
            </button>
        </form>
    </div>
</nav>