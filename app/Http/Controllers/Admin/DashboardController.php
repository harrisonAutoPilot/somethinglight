<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'ordersToday' => Order::query()->whereDate('created_at', today())->count(),
            'paidTotal' => Order::query()->where('status', 'paid')->orWhere('status', 'delivered')->sum('total'),
            'activePlans' => Subscription::query()->where('status', 'active')->count(),
            'customers' => User::query()->where('role', 'customer')->count(),
            'lowStock' => Ingredient::query()->whereColumn('on_hand', '<=', 'reorder_point')->orderBy('name')->get(),
            'recentOrders' => Order::query()->with('user')->latest()->take(8)->get(),
        ]);
    }
}
