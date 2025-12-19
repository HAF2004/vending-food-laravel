<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of orders with relationships
     */
    public function index()
    {
        $orders = Order::with(['user', 'details.food'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order details
     */
    public function show(Order $order)
    {
        $order->load(['user', 'details.food']);
        return view('admin.orders.show', compact('order'));
    }
}
