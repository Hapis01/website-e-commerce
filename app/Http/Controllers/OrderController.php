<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items', 'shipment'])
            ->latest()
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['items.product.images', 'shipment.tracks']);
        return view('orders.show', compact('order'));
    }

    public function track(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['shipment.tracks']);
        return view('orders.track', compact('order'));
    }

    private function authorizeOrder(Order $order)
    {
        if (!$order->user_id || $order->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
