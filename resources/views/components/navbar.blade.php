<nav class="navbar">
    <a href="{{ url('/') }}" class="navbar-brand">{{ config('app.name', 'Training Institute') }}</a>
    <div class="navbar-links">
        @auth
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>
            <span class="navbar-user">
                {{ auth()->user()->name }}
                @if (auth()->user()->isAdmin())
                    <span class="badge badge-admin">Admin</span>
                @endif
            </span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Log out</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</nav>
