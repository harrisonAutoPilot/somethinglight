<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Services\InventoryService;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.inventory.index', [
            'search' => $search,
            'ingredients' => Ingredient::query()
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Search::like($search)))
                ->orderBy('name')
                ->get(),
            'movements' => InventoryMovement::query()->with('ingredient', 'user')->latest()->take(30)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'unit' => 'required|string|max:12',
            'reorder_point' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'opening' => 'nullable|numeric|min:0',
        ]);
        $ingredient = Ingredient::query()->create([
            'name' => $data['name'],
            'sku' => strtoupper(Str::slug($data['name'], '-')),
            'unit' => $data['unit'],
            'reorder_point' => $data['reorder_point'],
            'cost_per_unit' => $data['cost_per_unit'],
            'on_hand' => 0,
        ]);
        if ((float) ($data['opening'] ?? 0) > 0) {
            app(InventoryService::class)->receive($ingredient, (float) $data['opening'], $request->user()->id, 'Opening stock');
        }

        return back()->with('status', $ingredient->name.' added to the store.');
    }

    public function receive(Request $request, Ingredient $ingredient, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => 'required|numeric|min:0.001',
            'note' => 'nullable|string|max:180',
        ]);
        $inventory->receive($ingredient, (float) $data['quantity'], $request->user()->id, $data['note'] ?? 'Delivery received');

        return back()->with('status', 'Stock received for '.$ingredient->name.'.');
    }

    public function adjust(Request $request, Ingredient $ingredient, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'on_hand' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:180',
        ]);
        $inventory->adjust($ingredient, (float) $data['on_hand'], $request->user()->id, $data['note'] ?? 'Count adjustment');

        return back()->with('status', 'Count updated for '.$ingredient->name.'.');
    }

    public function waste(Request $request, Ingredient $ingredient, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => 'required|numeric|min:0.001',
            'note' => 'nullable|string|max:180',
        ]);
        $inventory->waste($ingredient, (float) $data['quantity'], $request->user()->id, $data['note'] ?? 'Waste');

        return back()->with('status', 'Waste recorded.');
    }

    public function kitchen(): View
    {
        $orders = Order::query()
            ->with('items.meal', 'user')
            ->whereDate('delivery_date', today())
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('same_day', 'desc')
            ->get();
        $tally = [];
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $key = $item->name.'|'.$item->goal;
                $tally[$key]['name'] = $item->name;
                $tally[$key]['goal'] = $item->goal;
                $tally[$key]['qty'] = ($tally[$key]['qty'] ?? 0) + $item->quantity;
                $tally[$key]['same_day'] = $item->same_day;
            }
        }

        return view('admin.kitchen.index', compact('orders', 'tally'));
    }
}
