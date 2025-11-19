@extends('layouts.app')

@section('title', 'Create Post')

@section('content')

<div class="max-w-2xl mx-auto py-10 px-6">
    <div class="bg-white shadow-md rounded-2xl p-8 hover:shadow-lg transition-all duration-300">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Create New Post</h1>
     

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-6"  enctype="multipart/form-data">
            @csrf

            <!-- Title Input -->
            <div>
                <label for="title" class="block text-gray-700 font-medium mb-2">Post Title</label>
                <input type="text" name="title" id="title"
                    value="{{ old('title') }}"
                    placeholder="Enter your post title"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition duration-200">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Body Input -->
            <div>
                <label for="body" class="block text-gray-700 font-medium mb-2">Post Body</label>
                <textarea name="body" id="body" rows="6"
                    placeholder="Write your content here..."
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition duration-200 resize-none">{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <input type="file" name="Post_pic" id="Post_pic">
           

            

            <!-- Submit Button -->
            <div class="flex justify-center">
                <button type="submit"
                    class="bg-blue-500 text-white font-semibold px-8 py-3 rounded-xl hover:bg-blue-600 transition duration-200">
                    Publish Post
                </button>
            </div>
        </form>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('posts.index') }}" 
           class="text-blue-500 hover:text-blue-700 font-medium inline-flex items-center">
            ← Back to all posts
        </a>
    </div>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('body');
</script>
@endsection
