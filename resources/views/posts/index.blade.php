@extends('layouts.app')

@section('title', 'Posts')

@section('content')

<div class="max-w-5xl mx-auto py-10 px-6">
    <h1 class="text-4xl font-extrabold text-center text-indigo-600 mb-3">📚 Blog Posts</h1>
    <p class="text-center text-gray-600 mb-10">Discover the latest updates and insights</p>

    @if($post->count() > 0)
        <div class="space-y-8">
            @foreach($post as $p)
                <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-8 hover:shadow-lg transition-all duration-300">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $p->title }}</h2>
                    <p class="text-gray-500 text-sm mb-4">
                        Published on {{ $p->created_at->format('F j, Y') }} 
                    </p>

                    <p class="text-gray-500 text-sm mb-4">
                         By {{$p->user->name}}
                    </p>



                         <!-- Post Image -->
@if($p->Post_pic !== 'noimage.jpg')
<img 
    src="{{ asset('storage/Post_covers/' . $p->Post_pic) }}" 
    alt="Post Image" 
    class="mt-6 rounded-lg shadow-md w-40" 
>
@else
<!-- If you want to show default also -->
<img 
    src="{{ asset('storage/Post_covers/noimage.jpg') }}" 
    alt="No Image Available" 
    class="mt-6 rounded-lg shadow-md w-40" 
>
@endif


                    <div class="text-gray-700 leading-relaxed mb-4 line-clamp-3">
                        {!! Str::limit(strip_tags($p->body), 250, '...') !!}
                    </div>

                    <a href="{{ route('posts.show', $p->id) }}" 
                       class="inline-flex items-center text-indigo-600 font-medium hover:text-indigo-800 transition">
                        Read more
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $post->links('pagination::tailwind') }}
        </div>

    @else
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm">
            <p class="text-gray-500 text-lg">No posts available right now.</p>
        </div>
    @endif
</div>
@endsection
