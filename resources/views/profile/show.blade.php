@extends('layouts.app')

@section('title', 'Profile - Remixer')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl shadow-xl p-8 border-4 border-blue-300">
        <h1 class="text-4xl font-extrabold mb-8 text-blue-600">
            Profile Settings
        </h1>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-bold text-gray-800 mb-2">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-gray-800 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('email')
                    <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-gray-800 mb-2">New Password (leave blank to keep current)</label>
                <input id="password" type="password" name="password"
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('password')
                    <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-gray-800 mb-2">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                    Update Profile
                </button>
                <a href="{{ route('posts.index') }}" class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>

        <div class="mt-8 pt-8 border-t-4 border-blue-300">
            <h2 class="text-2xl font-extrabold text-blue-600 mb-4">Account Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-100 rounded-3xl p-6 border-4 border-blue-400">
                    <div class="text-sm text-gray-700 mb-2 font-bold">Total Posts</div>
                    <div class="text-3xl font-extrabold text-blue-600">{{ $totalPosts }}</div>
                </div>
                <div class="bg-blue-100 rounded-3xl p-6 border-4 border-blue-400">
                    <div class="text-sm text-gray-700 mb-2 font-bold">Total Tweets</div>
                    <div class="text-3xl font-extrabold text-blue-600">{{ $totalTweets }}</div>
                </div>
                <div class="bg-blue-100 rounded-3xl p-6 border-4 border-blue-400">
                    <div class="text-sm text-gray-700 mb-2 font-bold">Member Since</div>
                    <div class="text-xl font-extrabold text-blue-600">{{ $user->created_at->format('M Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

