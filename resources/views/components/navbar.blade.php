<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-6">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition">
            {{ config('app.name', 'Training Institute') }}
        </a>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <span class="text-sm text-gray-300 px-2 flex items-center gap-1.5">
                    <span>{{ auth()->user()->name }}</span>
                    @if (auth()->user()->isAdmin())
                        <span class="bg-amber-200 text-amber-900 text-xs font-semibold px-2 py-0.5 rounded-full">Admin</span>
                    @endif
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-md text-sm font-medium text-gray-300 border border-gray-700 hover:bg-gray-800 hover:text-white transition cursor-pointer">
                        Log out
                    </button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
