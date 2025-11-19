@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="max-w-3xl mx-auto py-10 px-6 ">
    <div class="bg-white shadow-md rounded-2xl p-8 hover:shadow-lg transition-all duration-300">
        <!-- Title -->
        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>

        <!-- Date -->
        <p class="text-gray-500 text-sm mb-6">
            Published on {{ $post->created_at->format('F j, Y') }}
        </p>

        <!-- Post Image -->
@if($post->Post_pic !== 'noimage.jpg')
<img 
    src="{{ asset('storage/Post_covers/' . $post->Post_pic) }}" 
    alt="Post Image" 
    class="mt-6 rounded-lg shadow-md w-full md:w-1/2"
>
@else
<!-- If you want to show default also -->
<img 
    src="{{ asset('storage/Post_covers/noimage.jpg') }}" 
    alt="No Image Available" 
    class="mt-6 rounded-lg shadow-md w-full md:w-1/2"
>
@endif

        <!-- Body -->
        <div class="prose max-w-none text-gray-700 leading-relaxed mb-8 mt-10">
            {!! $post->body !!}
            
        </div>

        


        

        <!-- Action Buttons -->
        @auth
    @if(auth()->id() === $post->user_id)
        <!-- Action Buttons -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">

            {{-- Edit Button --}}
            <a href="{{ route('posts.edit', $post->id) }}" 
               class="inline-flex items-center justify-center bg-yellow-500 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-yellow-600 shadow-sm transition">
                ✏️ Edit Post
            </a>

            {{-- Delete Button --}}
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this post?')"
                    class="inline-flex items-center justify-center bg-red-500 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-red-600 shadow-sm transition">
                    🗑️ Delete Post
                </button>
            </form>

        </div>
    @endif
@endauth
    </div>

    <!-- Back link -->
    <div class="mt-8 text-center">
        <a href="{{ route('posts.index') }}" 
           class="text-blue-500 hover:text-blue-700 font-medium inline-flex items-center transition">
            ← Back to all posts
        </a>
    </div>
</div>
@endsection
