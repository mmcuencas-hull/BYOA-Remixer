@extends('layouts.app')

@section('title', 'Create Post - Remixer')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl shadow-xl p-8 border-4 border-blue-300">
        <h1 class="text-4xl font-extrabold mb-8 text-blue-600">
            Create New Blog Post
        </h1>

        <form method="POST" action="{{ route('posts.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-bold text-gray-800 mb-2">Title (Optional)</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}"
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('title')
                    <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-bold text-gray-800 mb-2">Blog Post Content</label>
                <textarea id="content" name="content" rows="15" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm"
                    placeholder="Paste your blog post content here...">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                    Save Post
                </button>
                <a href="{{ route('posts.index') }}" class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

