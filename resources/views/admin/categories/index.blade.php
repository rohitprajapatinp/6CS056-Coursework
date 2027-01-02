@extends('layouts.app')

@section('title', 'Manage Categories - Admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Back to Dashboard</a>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">
            + Add Category
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Slug</th>
                    <th class="px-4 py-3 font-medium">Destinations</th>
                    <th class="px-4 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $category->destinations_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-emerald-700 hover:underline mr-3">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline"
                                onsubmit="return confirm('Delete this category and all destinations inside it?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                            No categories yet. Click "Add Category" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection