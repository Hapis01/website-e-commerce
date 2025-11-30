@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Orders</h1>
    <table class="min-w-full">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Order</th>
                <th class="py-2">User</th>
                <th class="py-2">Total</th>
                <th class="py-2">Status</th>
                <th class="py-2">Payment</th>
                <th class="py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-b">
                    <td class="py-2">{{ $order->order_number }}</td>
                    <td class="py-2">{{ optional($order->user)->name ?? '-' }}</td>
                    <td class="py-2">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                    <td class="py-2">
                        @php
                            $statusMap = [
                                'processing' => 'Dikemas',
                                'shipped' => 'Sedang diantar',
                                'delivered' => 'Sampai tujuan',
                            ];
                        @endphp
                        {{ $statusMap[$order->status] ?? ucfirst($order->status) }}
                    </td>
                    <td class="py-2">{{ ucfirst($order->payment_status) }}</td>
                    <td class="py-2"><a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection