<nav>
    <a href="{{ route('dashboard') }}"
        class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('home') }}"
        class="{{ request()->routeIs('home') ? 'active' : '' }}">
        Home
    </a>

    <a href="{{ route('about') }}"
        class="{{ request()->routeIs('about') ? 'active' : '' }}">
        About
    </a>

    <a href="{{ route('customers.index') }}"
        class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
        Customers
    </a>

    <a href="{{ route('users.index') }}"
        class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
        Users
    </a>

    @auth
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-logout">Log Out</button>
    </form>
    @else
    <a href="{{ route('login') }}">Log In</a>
    @endauth
</nav>