@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Create Product</h1>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <input name="name" class="border-gray-300 rounded" placeholder="Name" required>
        <input name="price" type="number" step="0.01" class="border-gray-300 rounded" placeholder="Price" required>
        <input name="compare_price" type="number" step="0.01" class="border-gray-300 rounded" placeholder="Compare Price">
        <input name="cost" type="number" step="0.01" class="border-gray-300 rounded" placeholder="Cost">
        <input name="sku" class="border-gray-300 rounded" placeholder="SKU">
        <input name="barcode" class="border-gray-300 rounded" placeholder="Barcode">
        <input name="quantity" type="number" class="border-gray-300 rounded" placeholder="Quantity" required>
        <select name="category_id" class="border-gray-300 rounded" required>
            <option value="">Select Category</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <input name="brand" class="border-gray-300 rounded" placeholder="Brand">
        <input name="model" class="border-gray-300 rounded" placeholder="Model">
        <input name="weight" type="number" step="0.01" class="border-gray-300 rounded" placeholder="Weight">
        <input name="dimensions" class="border-gray-300 rounded" placeholder="Dimensions">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_visible" value="1" checked> Visible</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1"> Featured</label>
        <input type="datetime-local" name="published_at" class="border-gray-300 rounded">
        <textarea name="short_description" class="border-gray-300 rounded md:col-span-2" rows="2" placeholder="Short description"></textarea>
        <textarea name="description" class="border-gray-300 rounded md:col-span-2" rows="6" placeholder="Description" required></textarea>
        <input type="file" name="images[]" multiple class="md:col-span-2">
        <div class="md:col-span-2 text-right">
            <button class="bg-indigo-600 text-white px-6 py-3 rounded">Save</button>
        </div>
    </form>
</div>
@endsection