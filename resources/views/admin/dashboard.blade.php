@extends('layouts.app')

@section('title', 'Admin Dashboard - Nepal Travel Explorer')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
        <p class="text-sm text-slate-500">Overview of Nepal Travel Explorer.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Destinations</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $destinationsCount }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Categories</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $categoriesCount }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Users</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $usersCount }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Reviews</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $reviewsCount }}</p>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.categories.index') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">
            Manage Categories
        </a>
    </div>
@endsection