<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Remixer - Transform Your Blog Posts into Engaging Tweets</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-50 min-h-screen font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-xl border-b-4 border-blue-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="/" class="text-3xl font-extrabold bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 bg-clip-text text-transparent hover:scale-105 transition-transform">
                        Remixer
                    </a>
                </div>
                <div class="flex items-center space-x-2">
                    @auth
                        <a href="{{ route('posts.index') }}" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                            Posts
                        </a>
                        <a href="{{ route('profile.show') }}" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                            Profile
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center mb-12">
                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-800 mb-4">
                    Transform Your Blog Posts into
                    <span class="text-blue-600">Engaging Tweets</span>
                </h1>
                <p class="text-lg text-gray-600 font-medium max-w-2xl mx-auto mb-8">
                    Paste your blog post content and let AI generate 10 unique, ready-to-post tweets. 
                    Manage, edit, and track your social media content all in one place.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-md font-semibold text-sm hover:bg-blue-700 transition-colors">
                        Start Creating Tweets
                    </a>
                    <a href="{{ route('login') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-md font-semibold text-sm hover:bg-gray-200 transition-colors">
                        Already have an account?
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <h2 class="text-3xl font-extrabold text-blue-600 text-center mb-12">
                Everything You Need to Amplify Your Content
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">AI-Powered Generation</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Use ChatGPT to automatically generate 10 unique tweets from your blog post content. 
                        No more staring at a blank screen.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Smart Organization</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Organize tweets by status: Unused, Posted, or Discarded. Never lose track of 
                        what you've shared and what's still available.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Easy Editing</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Edit tweets on the fly with auto-save. Character counter ensures you stay 
                        within the 280-character limit. No hashtags or mentions cluttering your content.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">One-Click Copy</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Copy tweets to your clipboard instantly. Ready to paste into Twitter, 
                        LinkedIn, or any social platform.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Search & Archive</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Quickly find your blog posts with powerful search. Archive old posts 
                        without deleting them, keeping your workspace clean.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Mobile Optimized</h3>
                    <p class="text-gray-600 text-sm font-medium">
                        Beautiful, responsive design that works perfectly on desktop, tablet, 
                        and mobile devices. Manage your content anywhere.
                    </p>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="bg-white border-t-4 border-blue-300 py-12 lg:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-extrabold text-blue-600 text-center mb-12">
                    How It Works
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-extrabold mx-auto mb-4">
                            1
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Paste Your Blog Post</h3>
                        <p class="text-gray-600 text-sm font-medium">
                            Create a new post and paste your blog content. 
                            Add a title (optional) to help organize your posts.
                        </p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-extrabold mx-auto mb-4">
                            2
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Generate 10 Tweets</h3>
                        <p class="text-gray-600 text-sm font-medium">
                            Click "Generate 10 Tweets" and let AI create unique, 
                            engaging tweets from your content in seconds.
                        </p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-extrabold mx-auto mb-4">
                            3
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Edit & Share</h3>
                        <p class="text-gray-600 text-sm font-medium">
                            Review, edit, and organize your tweets. Mark them as posted, 
                            copy to clipboard, or discard what you don't need.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="bg-white rounded-3xl shadow-xl p-8 lg:p-12 border-4 border-blue-300 text-center">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-800 mb-4">
                    Ready to Transform Your Content?
                </h2>
                <p class="text-lg text-gray-600 font-medium mb-8 max-w-2xl mx-auto">
                    Join Remixer today and start turning your blog posts into engaging social media content. 
                    It's free to get started.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-md font-semibold text-sm hover:bg-blue-700 transition-colors">
                        Create Free Account
                    </a>
                    <a href="{{ route('login') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-md font-semibold text-sm hover:bg-gray-200 transition-colors">
                        Sign In
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t-4 border-blue-300 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-600 text-sm font-medium">
                    © {{ date('Y') }} Remixer. Transform your blog posts into engaging tweets.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
