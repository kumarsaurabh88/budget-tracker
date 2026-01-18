@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-900">Expense Categories</h1>
    <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        <i class="fas fa-plus"></i> New Category
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($categories as $category)
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: {{ $category->color }}20">
                    <i class="fas fa-tag text-xl" style="color: {{ $category->color }}"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $category->expenses_count }} expenses</p>
                </div>
            </div>
        </div>
        
        @if($category->description)
        <p class="text-gray-600 text-sm mb-4">{{ $category->description }}</p>
        @endif
        
        <div class="flex space-x-2">
            <a href="{{ route('categories.edit', $category) }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded">
                Edit
            </a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-100 hover:bg-red-200 text-red-600 py-2 rounded">
                    Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full bg-white p-12 rounded-lg shadow text-center">
        <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 mb-4">No categories yet. Create your first category to start tracking expenses.</p>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded">
            Create First Category
        </a>
    </div>
    @endforelse
</div>
@endsection
