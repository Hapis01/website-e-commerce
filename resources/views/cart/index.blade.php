@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Your Cart</h1>
    @if($cartItems->isEmpty())
        <p class="text-gray-600">Your cart is empty.</p>
    @else
        <table class="min-w-full">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Product</th>
                    <th class="py-2">Price</th>
                    <th class="py-2">Qty</th>
                    <th class="py-2">Total</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
            @php $grand = 0; @endphp
            @foreach($cartItems as $item)
                @php $total = $item->quantity * $item->product->price; $grand += $total; @endphp
                <tr class="border-b">
                    <td class="py-2 flex items-center gap-3">
                        @php $pi = optional($item->product->primary_image)->image_path; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/80'; @endphp
                        <img src="{{ $src }}" class="w-16 h-16 object-cover rounded" />
                        <span>{{ $item->product->name }}</span>
                    </td>
                    <td class="py-2">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                    <td class="py-2">
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}" class="w-20 border-gray-300 rounded" />
                            <button class="px-3 py-1 border rounded">Update</button>
                        </form>
                    </td>
                    <td class="py-2">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td class="py-2">
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4 flex items-center justify-between">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                <button class="px-4 py-2 border rounded">Clear Cart</button>
            </form>
            <div class="text-xl font-semibold">Grand Total: Rp {{ number_format($grand, 0, ',', '.') }}</div>
        </div>
        <div class="mt-6 text-right">
            <a href="{{ route('checkout.show') }}" class="bg-indigo-600 text-white px-6 py-3 rounded button" data-loading="true">Lanjut ke Checkout</a>
        </div>
    @endif
</div>
@endsection