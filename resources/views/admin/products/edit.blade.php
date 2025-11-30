@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Edit Product</h1>
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <input name="name" class="border-gray-300 rounded" value="{{ $product->name }}" required>
            <input name="price" type="number" step="0.01" class="border-gray-300 rounded" value="{{ $product->price }}" required>
            <input name="compare_price" type="number" step="0.01" class="border-gray-300 rounded" value="{{ $product->compare_price }}">
            <input name="cost" type="number" step="0.01" class="border-gray-300 rounded" value="{{ $product->cost }}">
            <input name="sku" class="border-gray-300 rounded" value="{{ $product->sku }}">
            <input name="barcode" class="border-gray-300 rounded" value="{{ $product->barcode }}">
            <input name="quantity" type="number" class="border-gray-300 rounded" value="{{ $product->quantity }}" required>
            <select name="category_id" class="border-gray-300 rounded" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected($product->category_id==$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <input name="brand" class="border-gray-300 rounded" value="{{ $product->brand }}">
            <input name="model" class="border-gray-300 rounded" value="{{ $product->model }}">
            <input name="weight" type="number" step="0.01" class="border-gray-300 rounded" value="{{ $product->weight }}">
            <input name="dimensions" class="border-gray-300 rounded" value="{{ $product->dimensions }}">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_visible" value="1" @checked($product->is_visible)> Visible</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured)> Featured</label>
            <input type="datetime-local" name="published_at" class="border-gray-300 rounded" value="{{ optional($product->published_at)->format('Y-m-d\TH:i') }}">
            <textarea name="short_description" class="border-gray-300 rounded md:col-span-2" rows="2">{{ $product->short_description }}</textarea>
            <textarea name="description" class="border-gray-300 rounded md:col-span-2" rows="6" required>{{ $product->description }}</textarea>
            <input type="file" name="images[]" multiple class="md:col-span-2">
            <div class="md:col-span-2 text-right">
                <button class="bg-indigo-600 text-white px-6 py-3 rounded">Update</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Images</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($product->images as $img)
                <div class="border rounded p-2 text-center">
                    @php $p = $img->image_path; $src = preg_match('/^https?:/',$p)? $p : asset($p); @endphp
                    <img src="{{ $src }}" class="w-full h-32 object-cover rounded mb-2" />
                    <div class="flex items-center justify-center gap-2">
                        @if(!$img->is_primary)
                            <form action="{{ route('admin.products.images.primary', [$product, $img]) }}" method="POST">
                                @csrf
                                <button class="px-2 py-1 border rounded text-sm">Make Primary</button>
                            </form>
                        @else
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Primary</span>
                        @endif
                        <form action="{{ route('admin.products.images.delete', [$product, $img]) }}" method="POST" onsubmit="return confirm('Delete image?');">
                            @csrf @method('DELETE')
                            <button class="px-2 py-1 border rounded text-sm text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection