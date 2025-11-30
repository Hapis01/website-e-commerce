<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = $this->getCart();
        $cartItems = $cart->items()->with('product.images')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.show', compact('cartItems'));
    }

    public function process(Request $request)
    {
        $cart = $this->getCart();
        $cartItems = $cart->items()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'billing_name' => 'required|string|max:255',
            'billing_email' => 'required|email|max:255',
            'billing_phone' => 'required|string|max:20',
            'billing_address' => 'required|string',
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:credit_card,bank_transfer,e_wallet,cash_on_delivery',
            'customer_note' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            $shippingCost = $this->calculateShipping($cartItems);
            $taxAmount = (int) round($subtotal * 0.10);
            $discountAmount = 0;
            $finalAmount = $subtotal + $shippingCost + $taxAmount - $discountAmount;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id() ?? null,
                'status' => 'pending',
                'total_amount' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'billing_address' => json_encode([
                    'name' => $validated['billing_name'],
                    'email' => $validated['billing_email'],
                    'phone' => $validated['billing_phone'],
                    'address' => $validated['billing_address']
                ]),
                'shipping_address' => json_encode([
                    'name' => $validated['shipping_name'],
                    'email' => $validated['shipping_email'],
                    'phone' => $validated['shipping_phone'],
                    'address' => $validated['shipping_address']
                ]),
                'customer_note' => $validated['customer_note']
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_price' => $cartItem->product->price,
                    'quantity' => $cartItem->quantity,
                    'total_price' => $cartItem->quantity * $cartItem->product->price
                ]);

                // Update product quantity
                if ($cartItem->product->track_quantity) {
                    $cartItem->product->decrement('quantity', $cartItem->quantity);
                }
            }

            // Create shipment
            $shipment = Shipment::create([
                'order_id' => $order->id,
                'tracking_number' => Shipment::generateTrackingNumber(),
                'carrier' => 'Standard Shipping',
                'service' => 'Regular',
                'estimated_delivery' => now()->addDays(5),
                'status' => 'pending',
                'shipping_cost' => $shippingCost
            ]);

            // Clear cart
            $cart->items()->delete();
            if (auth()->check()) {
                $cart->delete();
            }

            DB::commit();

            return back()->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    private function getCart()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->first();
        } else {
            $sessionId = session()->get('cart_session_id');
            return Cart::where('session_id', $sessionId)->first();
        }
    }

    private function calculateShipping($cartItems)
    {
        // Shipping in Rupiah: base Rp10.000 + Rp2.000 per item
        $baseCost = 10000;
        $itemCost = $cartItems->sum('quantity') * 2000;
        return $baseCost + $itemCost;
    }
}