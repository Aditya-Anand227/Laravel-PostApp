<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Laravel App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Navbar -->
    <!-- <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-xl font-semibold text-indigo-600">MyApp</a>
                </div>

                <div>
                    <ul class="flex space-x-6 items-center">
                        @auth
                            <li>
                                <a href="{{ route('dashboard') }}" class="hover:text-indigo-500 transition">
                                    Dashboard
                                </a>
                            </li>

                            <li class="text-gray-600">
                                Welcome, <span class="font-medium text-indigo-600">{{ Auth::user()->name }}</span>
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:text-red-600 transition">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @endauth

                        @guest
                            <li>
                                <a href="{{ route('login') }}" class="hover:text-indigo-500 transition">
                                    Login
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('register') }}" class="hover:text-indigo-500 transition">
                                    Register
                                </a>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </div>
    </nav> -->

    <nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" class="text-xl font-semibold text-indigo-600">MyApp</a>

                {{-- ✅ Only show these links when user is logged in --}}
                @auth
                    <a href="{{ route('posts.index') }}" class="hover:text-indigo-500 transition">
                        Posts
                    </a>
                    <a href="{{ route('posts.create') }}" class="hover:text-indigo-500 transition">
                        Create Post
                    </a>
                @endauth
            </div>

            <div>
                <ul class="flex space-x-6 items-center">
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="hover:text-indigo-500 transition">
                                Dashboard
                            </a>
                        </li>

                        <li class="text-gray-600">
                            Welcome, <span class="font-medium text-indigo-600">{{ Auth::user()->name }}</span>
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-600 transition">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endauth

                    @guest
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-indigo-500 transition">
                                Login
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="hover:text-indigo-500 transition">
                                Register
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</nav>


    <!-- Page Content -->
    <main class="max-w-6xl mx-auto py-10 px-6">
        @yield('content')
    </main>

</body>
</html>
