<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'recent_products' => Product::latest()->take(5)->get(),
            'low_stock_products' => Product::where('stock', '<', 10)->get(),
        ];

        return view('admin.dashboard', $data);
    }
}
