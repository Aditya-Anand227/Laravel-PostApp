@extends('layouts.app')


@section('content')

    <div class="text-center">
        <h1>Home Page</h1>
        <p class="lead">Welcome to my Laravel Practice App.</p>

        @auth
        <a href="/posts" class="btn btn-primary mt-3">View Posts</a>
        @endauth
    </div>
@endsection
