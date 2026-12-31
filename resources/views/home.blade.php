@extends('layouts.app')

@section('title', 'Home - Nepal Travel Explorer')

@section('content')
    <div class="bg-white border border-slate-200 rounded-xl p-8 text-center">
        <h1 class="text-3xl font-bold text-slate-900 mb-3">Discover Nepal</h1>
        <p class="text-slate-600 max-w-xl mx-auto mb-6">
            Explore trekking routes, peaceful lakes, heritage sites, and national parks across Nepal.
        </p>

        @auth
            <p class="text-sm text-emerald-700 font-medium">
                Logged in as {{ Auth::user()->name }} (Role: {{ Auth::user()->role }})
            </p>
        @else
            <div class="flex justify-center gap-3">
                <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">
                    Get Started
                </a>
                <a href="{{ route('login') }}" class="border border-slate-300 text-slate-700 px-5 py-2 rounded-lg text-sm font-medium hover:bg-slate-100">
                    Login
                </a>
            </div>
        @endauth
    </div>
@endsection