@extends('layouts.app')

@section('title', 'Edit Category - Admin')

@section('content')
    <div class="max-w-lg mx-auto bg-white border border-slate-200 rounded-xl p-6">
        <h1 class="text-2xl font-bold mb-1">Edit Category</h1>
        <p class="text-sm text-slate-500 mb-6">Update category details below.</p>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1">Description (optional)</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700 cursor-pointer">
                    Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection