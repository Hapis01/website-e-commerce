@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Order {{ $order->order_number }}</h1>
                <div class="text-sm text-gray-600">Placed {{ $order->created_at->format('Y-m-d H:i') }}</div>
            </div>
            <div class="space-x-2">
                <span class="px-2 py-1 rounded text-xs {{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                <span class="px-2 py-1 rounded text-xs {{ $order->payment_status_badge }}">{{ ucfirst($order->payment_status) }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Items</h2>
        <div class="divide-y">
            @foreach($order->items as $item)
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @php $img = optional($item->product)->primary_image; $pi = $img? $img->image_path : null; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/60'; @endphp
                        <img src="{{ $src }}" class="w-16 h-16 object-cover rounded" />
                        <div>
                            <div class="font-semibold">{{ $item->product_name }}</div>
                            <div class="text-sm text-gray-500">Qty: {{ $item->quantity }}</div>
                        </div>
                    </div>
                    <div class="font-semibold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 border-t pt-3 text-right space-y-1">
            <div>Subtotal: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            <div>Tax: Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</div>
            <div>Shipping: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
            <div>Discount: -Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</div>
            <div class="text-xl font-bold">Total: Rp {{ number_format($order->final_amount, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-xl font-semibold mb-3">Shipping</h2>
            @php $ship = $order->shipment; @endphp
            @if($ship)
                <div class="text-sm text-gray-700">Carrier: {{ $ship->carrier ?? '-' }}</div>
                <div class="text-sm text-gray-700">Service: {{ $ship->service ?? '-' }}</div>
                <div class="text-sm text-gray-700">Tracking: {{ $ship->tracking_number }}</div>
                <div class="text-sm text-gray-700">Status: <span class="px-2 py-1 rounded text-xs {{ $ship->status_badge }}">{{ str_replace('_',' ', ucfirst($ship->status)) }}</span></div>
                <div class="mt-3"><a href="{{ route('orders.track', $order) }}" class="text-indigo-600">Track shipment</a></div>
            @else
                <div class="text-gray-600">Shipment not created yet.</div>
            @endif
        </div>
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-xl font-semibold mb-3">Addresses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div class="font-semibold mb-1">Billing</div>
                    @php $bill = json_decode($order->billing_address, true); @endphp
                    <div class="text-sm text-gray-700">{{ $bill['name'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $bill['email'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $bill['phone'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $bill['address'] ?? '' }}</div>
                </div>
                <div>
                    <div class="font-semibold mb-1">Shipping</div>
                    @php $addr = json_decode($order->shipping_address, true); @endphp
                    <div class="text-sm text-gray-700">{{ $addr['name'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $addr['email'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $addr['phone'] ?? '' }}</div>
                    <div class="text-sm text-gray-700">{{ $addr['address'] ?? '' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection