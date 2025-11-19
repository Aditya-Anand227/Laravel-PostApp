@extends('layouts.app')

@section('title', 'Your Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 space-y-6">

                <div class="flex items-center justify-between">
                   

                </div>

                <p class="text-gray-700 text-lg">
                    {{ __("You're logged in!") }}
                </p>

              
                {{-- ✅ Create Post Button --}}
                <a href="{{ route('posts.create') }}"
   class="inline-block bg-blue-600 text-white font-medium px-4 py-2 rounded-lg hover:bg-blue-700 transition">
    Create Post
</a>



<h2 class="font-semibold text-2xl text-gray-800">
    Welcome, {{ $user->name }}
</h2>

<h1 class="text-xl font-medium text-indigo-600">
    Your BLog Posts
   </h1>

   

@if($posts->count() > 0)
<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-300 bg-white rounded-lg overflow-hidden">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Title</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Excerpt</th>
                <th class="px-4 py-2 text-left font-semibold text-gray-700">Created</th>
                <th class="px-4 py-2 text-center font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($posts as $post)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-900">{{ $post->title }}</td>

                <td class="px-4 py-3 text-gray-700">
                    {!! Str::limit($post->body, 80) !!}
                </td>

                <td class="px-4 py-3 text-gray-500">
                    {{ $post->created_at->diffForHumans() }}
                </td>

                <td class="px-4 py-3 text-center space-x-2">

                    {{-- Edit --}}
                    <a href="{{ route('posts.edit', $post->id) }}"
                       class="inline-block px-3 py-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Edit
                    </a>

                    {{-- Delete --}}
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Are you sure you want to delete this post?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p class="text-gray-600">You have no posts yet.</p>
@endif



            </div>
        </div>
    </div>
</div>
@endsection
