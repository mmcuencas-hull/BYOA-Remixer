@extends('layouts.app')

@section('title', 'My Posts - Remixer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-blue-600">
            My Blog Posts
        </h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
            + New Post
        </a>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <form method="GET" action="{{ route('posts.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
                class="flex-1 px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-medium text-sm transition-all">
            <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('posts.index') }}" class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Posts Grid -->
    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <div class="bg-white rounded-3xl shadow-xl p-6 hover:shadow-2xl transition-all border-4 border-transparent hover:border-blue-300">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex-1">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600 transition-colors font-semibold">
                                {{ $post->title ?: 'Untitled Post' }}
                            </a>
                        </h2>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3 font-medium">
                        {{ Str::limit(strip_tags($post->content), 150) }}
                    </p>

                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4 font-semibold">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            {{ $post->tweets_count }} pending tweets
                        </span>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('posts.show', $post) }}" class="flex-1 bg-blue-100 text-blue-700 px-2.5 py-1 rounded-md text-center font-medium text-xs hover:bg-blue-200 transition-colors">
                            View
                        </a>
                        <form method="POST" action="{{ route('posts.archive', $post) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
                                Archive
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No posts yet</h3>
            <p class="text-gray-500 mb-6">Get started by creating your first blog post!</p>
            <a href="{{ route('posts.create') }}" class="inline-block bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                Create Your First Post
            </a>
        </div>
    @endif
</div>
@endsection

