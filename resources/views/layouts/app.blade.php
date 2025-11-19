<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Laravel App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="/" class="text-2xl font-bold tracking-wide">
                My<span class="text-indigo-400">Laravel</span>App
            </a>

            <!-- Mobile Toggle Button -->
            <button class="md:hidden focus:outline-none" id="menu-toggle">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Desktop Menu -->
            <ul class="hidden md:flex space-x-6 font-medium" id="menu">

                <!-- Public Links -->
                <li><a href="/" class="hover:text-indigo-400 transition">Home</a></li>
                <li><a href="/about" class="hover:text-indigo-400 transition">About</a></li>
                <li><a href="/services" class="hover:text-indigo-400 transition">Services</a></li>

                <!-- Auth Protected Links -->
             
                    <li><a href="/posts" class="hover:text-indigo-400 transition">Posts</a></li>
                    <li><a href="/posts/create" class="hover:text-indigo-400 transition">Create Post</a></li>
              

                <!-- User Auth Section -->
                @auth
                    <li class="flex items-center space-x-3">
                        <span class="text-gray-300">{{ Auth::user()->name }}</span>
                    </li>

                    <li>
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-400 transition">Dashboard</a>
                    </li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-red-400 transition">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-indigo-400 transition">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-indigo-400 transition">Register</a></li>
                @endauth
            </ul>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden px-6 pb-4 hidden" id="mobile-menu">

            <!-- Public Links -->
            <a href="/" class="block py-2 hover:text-indigo-400">Home</a>
            <a href="/about" class="block py-2 hover:text-indigo-400">About</a>
            <a href="/services" class="block py-2 hover:text-indigo-400">Services</a>

            <!-- Auth Protected Links -->
            @auth
                <a href="/posts" class="block py-2 hover:text-indigo-400">Posts</a>
                <a href="/posts/create" class="block py-2 hover:text-indigo-400">Create Post</a>
            @endauth

            <!-- User Auth Section -->
            @auth
                <a href="{{ route('dashboard') }}" class="block py-2 hover:text-indigo-400">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block py-2 hover:text-red-400 w-full text-left">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 hover:text-indigo-400">Login</a>
                <a href="{{ route('register') }}" class="block py-2 hover:text-indigo-400">Register</a>
            @endauth
        </div>
    </nav>
    @include('inc.messages')

    <!-- Main Content -->
    <main class="flex-grow max-w-6xl mx-auto px-6 py-8">
     
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-auto">
        <p>&copy; {{ date('Y') }} MyLaravelApp. All rights reserved.</p>
    </footer>

    <script>
        const toggleBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        toggleBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>


</html>
