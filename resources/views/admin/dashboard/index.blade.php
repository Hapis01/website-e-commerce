@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-white rounded shadow p-6"><div class="text-sm text-gray-500">Orders</div><div class="text-2xl font-bold">{{ $stats['orders_count'] }}</div></div>
    <div class="bg-white rounded shadow p-6"><div class="text-sm text-gray-500">Revenue</div><div class="text-2xl font-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div></div>
    <div class="bg-white rounded shadow p-6"><div class="text-sm text-gray-500">Products</div><div class="text-2xl font-bold">{{ $stats['products_count'] }}</div></div>
    <div class="bg-white rounded shadow p-6"><div class="text-sm text-gray-500">Users</div><div class="text-2xl font-bold">{{ $stats['users_count'] }}</div></div>
</div>

<div class="bg-white rounded shadow p-6 mt-6">
    <h2 class="text-xl font-semibold mb-4">Latest Orders</h2>
    <table class="min-w-full">
        <thead><tr class="text-left border-b"><th class="py-2">Order</th><th class="py-2">User</th><th class="py-2">Total</th><th class="py-2">Status</th></tr></thead>
        <tbody>
            @foreach($latestOrders as $o)
                <tr class="border-b">
                    <td class="py-2"><a href="{{ route('admin.orders.show', $o) }}" class="text-indigo-600">{{ $o->order_number }}</a></td>
                    <td class="py-2">{{ optional($o->user)->name ?? '-' }}</td>
                    <td class="py-2">Rp {{ number_format($o->final_amount, 0, ',', '.') }}</td>
                    <td class="py-2">{{ ucfirst($o->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection