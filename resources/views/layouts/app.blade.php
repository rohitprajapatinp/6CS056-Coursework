<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nepal Travel Explorer')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold text-emerald-700">
                Nepal Travel Explorer
            </a>

            {{-- Mobile menu toggle --}}
            <button id="menu-btn" type="button" class="md:hidden text-slate-700 border border-slate-300 rounded px-2.5 py-1 text-sm" aria-label="Toggle Menu">
                Menu
            </button>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Home</a>

                @auth
                    <span class="text-slate-500">Hi, {{ Auth::user()->name }}</span>
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-xs bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full hover:bg-emerald-200">Admin Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700 cursor-pointer">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-emerald-700">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-4 py-1.5 rounded-lg hover:bg-emerald-700">Register</a>
                @endauth
            </nav>
        </div>

        {{-- Mobile dropdown nav --}}
        <nav id="mobile-menu" class="hidden md:hidden border-t border-slate-200 px-4 py-3 space-y-2 text-sm bg-white">
            <a href="{{ route('home') }}" class="block py-1 hover:text-emerald-700">Home</a>

            @auth
                <p class="py-1 text-slate-500">Hi, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block py-1 text-emerald-700 font-semibold">Admin Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 py-1">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-1 hover:text-emerald-700">Login</a>
                <a href="{{ route('register') }}" class="block py-1 text-emerald-700 font-semibold">Register</a>
            @endauth
        </nav>
    </header>

    {{-- Main content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        {{-- Flash messages (HCI feedback) --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 text-center text-xs text-slate-500 py-4">
        &copy; {{ date('Y') }} Nepal Travel Explorer
    </footer>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>