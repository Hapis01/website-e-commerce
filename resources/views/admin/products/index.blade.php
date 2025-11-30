@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Create</a>
    </div>
    <table class="min-w-full">
        <thead><tr class="text-left border-b"><th class="py-2">Name</th><th class="py-2">Price</th><th class="py-2">Stock</th><th class="py-2">Visible</th><th class="py-2">Category</th><th class="py-2"></th></tr></thead>
        <tbody>
            @foreach($products as $p)
                <tr class="border-b">
                    <td class="py-2">{{ $p->name }}</td>
                    <td class="py-2">${{ number_format($p->price,2) }}</td>
                    <td class="py-2">{{ $p->quantity }}</td>
                    <td class="py-2">{{ $p->is_visible ? 'Yes' : 'No' }}</td>
                    <td class="py-2">{{ optional($p->category)->name }}</td>
                    <td class="py-2 flex gap-2">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-indigo-600">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection