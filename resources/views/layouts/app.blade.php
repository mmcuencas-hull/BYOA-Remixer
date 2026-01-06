<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Remixer - Blog to Tweet Generator')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-50 min-h-screen font-sans">
    @auth
    <nav class="bg-white shadow-xl border-b-4 border-blue-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('posts.index') }}" class="text-3xl font-extrabold bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 bg-clip-text text-transparent hover:scale-105 transition-transform">
                        Remixer
                    </a>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('posts.index') }}" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                        Posts
                    </a>
                    <a href="{{ route('profile.show') }}" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-8">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-blue-100 border-4 border-blue-500 text-blue-800 px-6 py-4 rounded-2xl shadow-lg font-semibold" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-red-100 border-4 border-red-500 text-red-800 px-6 py-4 rounded-2xl shadow-lg font-semibold" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

