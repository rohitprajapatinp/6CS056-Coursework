@extends('layouts.app')

@section('title', 'Login - Nepal Travel Explorer')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6">
        <h1 class="text-2xl font-bold mb-1">Login</h1>
        <p class="text-sm text-slate-500 mb-6">Sign in to manage your wishlist and reviews.</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @error('password')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-emerald-700 cursor-pointer">
                Login
            </button>
        </form>

        <p class="text-sm text-center text-slate-600 mt-4">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-emerald-700 font-medium hover:underline">Register</a>
        </p>
    </div>
@endsection