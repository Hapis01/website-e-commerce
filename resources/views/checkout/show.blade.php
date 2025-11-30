@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Checkout</h1>
        <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div class="md:col-span-2 font-semibold">Billing Information</div>
            <input name="billing_name" class="border-gray-300 rounded" placeholder="Full name" required>
            <input name="billing_email" type="email" class="border-gray-300 rounded" placeholder="Email" required>
            <input name="billing_phone" class="border-gray-300 rounded" placeholder="Phone" required>
            <input name="billing_address" class="border-gray-300 rounded md:col-span-2" placeholder="Address" required>

            <div class="md:col-span-2 font-semibold mt-4">Shipping Information</div>
            <input name="shipping_name" class="border-gray-300 rounded" placeholder="Full name" required>
            <input name="shipping_email" type="email" class="border-gray-300 rounded" placeholder="Email" required>
            <input name="shipping_phone" class="border-gray-300 rounded" placeholder="Phone" required>
            <input name="shipping_address" class="border-gray-300 rounded md:col-span-2" placeholder="Address" required>

            <div class="md:col-span-2 font-semibold mt-4">Payment</div>
            <select name="payment_method" class="border-gray-300 rounded md:col-span-2" required>
                <option value="credit_card">Credit Card</option>
                <option value="bank_transfer">Bank Transfer</option>
                <option value="e_wallet">E-Wallet</option>
                <option value="cash_on_delivery">Cash on Delivery</option>
            </select>
            <textarea name="customer_note" class="border-gray-300 rounded md:col-span-2" rows="3" placeholder="Notes (optional)"></textarea>

            <div class="md:col-span-2 mt-4 text-right">
                <button class="bg-green-600 text-white px-6 py-3 rounded" data-loading="true">Buat Pesanan</button>
            </div>
        </form>
    </div>
    <div>
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
            <div class="space-y-2">
                @php $subtotal = 0; @endphp
                @foreach($cartItems as $item)
                    @php $line = $item->quantity * $item->product->price; $subtotal += $line; @endphp
                    <div class="flex justify-between text-sm">
                        <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                        <span>Rp {{ number_format($line, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            @php $tax = (int) round($subtotal * 0.10); $shipping = 10000 + (2000 * $cartItems->sum('quantity')); $total = $subtotal + $tax + $shipping; @endphp
            <div class="mt-4 border-t pt-3 text-sm space-y-1">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Pajak (10%)</span><span>Rp {{ number_format($tax, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Ongkir</span><span>Rp {{ number_format($shipping, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold text-lg"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection