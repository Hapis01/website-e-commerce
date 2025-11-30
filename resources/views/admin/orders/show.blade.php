@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded shadow p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Order {{ $order->order_number }}</h1>
            <div class="flex gap-2">
                <form action="{{ route('admin.orders.status.update', $order) }}" method="POST" class="flex items-center gap-2">
                    @csrf @method('PUT')
                    <select name="status" class="border-gray-300 rounded">
                        <option value="processing" @selected($order->status=='processing')>Dikemas</option>
                        <option value="shipped" @selected($order->status=='shipped')>Sedang diantar</option>
                        <option value="delivered" @selected($order->status=='delivered')>Sampai tujuan</option>
                    </select>
                    <button class="px-3 py-1 border rounded">Update Status</button>
                </form>
                <form action="{{ route('admin.orders.payment-status.update', $order) }}" method="POST" class="flex items-center gap-2">
                    @csrf @method('PUT')
                    <select name="payment_status" class="border-gray-300 rounded">
                        @foreach(['pending','paid','failed','refunded'] as $s)
                            <option value="{{ $s }}" @selected($order->payment_status==$s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button class="px-3 py-1 border rounded">Update Payment</button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Items</h2>
        <div class="divide-y">
            @foreach($order->items as $item)
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <div class="font-semibold">{{ $item->product_name }}</div>
                        <div class="text-sm text-gray-500">Qty: {{ $item->quantity }}</div>
                    </div>
                    <div class="font-semibold">${{ number_format($item->total_price,2) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-semibold mb-3">Shipment</h2>
        @php $shipment = $order->shipment; @endphp
        <form action="{{ route('admin.orders.shipment.create', $order) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-2">
            @csrf
            <input name="carrier" value="{{ $shipment->carrier ?? '' }}" class="border-gray-300 rounded" placeholder="Carrier">
            <input name="service" value="{{ $shipment->service ?? '' }}" class="border-gray-300 rounded" placeholder="Service">
            <input type="date" name="estimated_delivery" value="{{ optional($shipment->estimated_delivery)->format('Y-m-d') }}" class="border-gray-300 rounded">
            <button class="px-4 py-2 border rounded">Save/Update Shipment</button>
        </form>
        @if($shipment)
            <div class="mt-4">
                <div class="font-semibold">Tracking: {{ $shipment->tracking_number }}</div>
                <form action="{{ route('admin.shipments.track.add', $shipment) }}" method="POST" class="mt-2 grid grid-cols-1 md:grid-cols-5 gap-2">
                    @csrf
                    <input name="status_update" class="border-gray-300 rounded md:col-span-2" placeholder="Status update" required>
                    <input name="location" class="border-gray-300 rounded" placeholder="Location (optional)">
                    <input name="note" class="border-gray-300 rounded md:col-span-2" placeholder="Note (optional)">
                    <button class="px-4 py-2 border rounded">Add Tracking</button>
                </form>
                <div class="mt-4 space-y-2">
                    @foreach($shipment->tracks as $t)
                        <div class="text-sm">{{ $t->track_date->format('Y-m-d H:i') }} - {{ $t->status_update }} @if($t->location) ({{ $t->location }}) @endif</div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection