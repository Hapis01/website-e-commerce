<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentTrack;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'shipment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'shipment.tracks', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|string']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate(['payment_status' => 'required|string']);
        $order->update(['payment_status' => $request->payment_status]);
        return back()->with('success', 'Payment status updated');
    }

    public function createShipment(Request $request, Order $order)
    {
        $request->validate([
            'carrier' => 'nullable|string',
            'service' => 'nullable|string',
            'estimated_delivery' => 'nullable|date'
        ]);

        $shipment = Shipment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'tracking_number' => Shipment::generateTrackingNumber(),
                'carrier' => $request->carrier,
                'service' => $request->service,
                'estimated_delivery' => $request->estimated_delivery,
                'status' => 'in_transit',
                'shipping_cost' => $order->shipping_cost,
            ]
        );

        $order->update(['status' => 'shipped']);

        return back()->with('success', 'Shipment created/updated');
    }

    public function addTracking(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status_update' => 'required|string',
            'location' => 'nullable|string',
            'note' => 'nullable|string'
        ]);

        ShipmentTrack::create([
            'shipment_id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'status_update' => $validated['status_update'],
            'location' => $validated['location'] ?? null,
            'note' => $validated['note'] ?? null,
            'track_date' => now(),
        ]);

        return back()->with('success', 'Tracking entry added');
    }
}
