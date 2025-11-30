@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Create Category</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-2">
            @csrf
            <input name="name" class="w-full border-gray-300 rounded" placeholder="Name" required>
            <textarea name="description" class="w-full border-gray-300 rounded" rows="3" placeholder="Description (optional)"></textarea>
            <select name="parent_id" class="w-full border-gray-300 rounded">
                <option value="">No parent</option>
                @foreach($all as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Categories</h2>
        <div class="space-y-4">
            @foreach($categories as $category)
                <div class="border rounded p-3">
                    <div class="font-semibold">{{ $category->name }}</div>
                    <div class="text-sm text-gray-600">{{ $category->description }}</div>
                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-2">
                        @csrf
                        @method('PUT')
                        <input name="name" value="{{ $category->name }}" class="border-gray-300 rounded">
                        <input name="description" value="{{ $category->description }}" class="border-gray-300 rounded">
                        <select name="parent_id" class="border-gray-300 rounded">
                            <option value="">No parent</option>
                            @foreach($all as $cat)
                                <option value="{{ $cat->id }}" @selected($category->parent_id == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <div class="md:col-span-3 flex gap-2">
                            <button class="px-4 py-2 border rounded">Update</button>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                @csrf @method('DELETE')
                                <button class="px-4 py-2 border rounded text-red-600">Delete</button>
                            </form>
                        </div>
                    </form>
                    @if($category->children->count())
                        <div class="mt-2 ml-4 text-sm">
                            @foreach($category->children as $child)
                                <div>- {{ $child->name }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection