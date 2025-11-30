<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orders_count' => Order::count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('final_amount'),
            'products_count' => Product::count(),
            'users_count' => User::count(),
        ];

        $latestOrders = Order::latest()->with('user')->limit(10)->get();

        return view('admin.dashboard.index', compact('stats', 'latestOrders'));
    }
}
