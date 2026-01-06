@extends('layouts.app')

@section('title', 'Register - Remixer')

@section('content')
<div class="max-w-md mx-auto mt-16">
    <div class="bg-white rounded-3xl shadow-2xl p-8 border-4 border-yellow-300">
        <h1 class="text-4xl font-extrabold text-center mb-8 text-blue-600">
            Create Account
        </h1>
        
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-2">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('email')
                    <p class="mt-1 text-sm text-red-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-800 mb-2">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                @error('password')
                    <p class="mt-1 text-sm text-red-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-2">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-700 font-semibold">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-bold">Login here</a>
        </p>
    </div>
</div>
@endsection

