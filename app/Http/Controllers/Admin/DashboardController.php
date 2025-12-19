<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_foods' => \App\Models\Food::count(),
            'total_orders' => \App\Models\Order::count(),
            'total_users' => \App\Models\User::where('role', 'user')->count(),
            'low_stock' => \App\Models\Food::where('stock', '<', 5)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
