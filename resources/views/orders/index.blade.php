@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">My Orders</h1>
    <table class="min-w-full">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Order</th>
                <th class="py-2">Date</th>
                <th class="py-2">Status</th>
                <th class="py-2">Payment</th>
                <th class="py-2">Total</th>
                <th class="py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-b">
                    <td class="py-2 font-semibold">{{ $order->order_number }}</td>
                    <td class="py-2">{{ $order->created_at->format('Y-m-d') }}</td>
                    <td class="py-2"><span class="px-2 py-1 rounded text-xs {{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                    <td class="py-2"><span class="px-2 py-1 rounded text-xs {{ $order->payment_status_badge }}">{{ ucfirst($order->payment_status) }}</span></td>
                    <td class="py-2">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                    <td class="py-2">
                        <a href="{{ route('orders.show', $order) }}" class="text-indigo-600">Details</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection