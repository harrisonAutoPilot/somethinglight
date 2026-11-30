<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InventoryService;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = Search::term($request);
        $orders = Order::query()
            ->with('user', 'location')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $like = Search::like($search);
                $query->where(function ($inner) use ($like) {
                    $inner->where('number', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load('user', 'items.meal', 'location', 'plan', 'schedule');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,paid,preparing,out_for_delivery,delivered,cancelled',
        ]);
        $previous = $order->status;
        if ($data['status'] === 'cancelled' && $previous !== 'cancelled') {
            $inventory->restore($order, $request->user()->id);
        }
        if ($data['status'] === 'paid' && ! $order->paid_at) {
            $order->paid_at = now();
        }
        $order->status = $data['status'];
        $order->save();
        if (in_array($data['status'], ['paid', 'preparing', 'delivered'], true) && ! $order->stock_committed && $order->items()->whereNotNull('meal_id')->exists()) {
            $inventory->commit($order->fresh('items.meal.ingredients'), $request->user()->id);
        }

        return back()->with('status', 'Order '.$order->number.' is now '.$order->status.'.');
    }
}
