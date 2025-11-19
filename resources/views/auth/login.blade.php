@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Login to your account</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-500">
                <span class="ml-2 text-gray-600 text-sm">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:text-blue-700">Forgot password?</a>
            @endif
        </div>

        <button type="submit"
            class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
            Log in
        </button>

        <p class="mt-4 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-700">Register</a>
        </p>
    </form>
</div>
@endsection
