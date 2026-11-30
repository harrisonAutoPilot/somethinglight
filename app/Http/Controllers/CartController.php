<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use App\Support\Tray;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart.index', [
            'lines' => Tray::lines(),
            'goal' => Tray::goal(),
        ]);
    }

    public function goal(Request $request): RedirectResponse
    {
        $data = $request->validate(['goal' => 'required|in:'.implode(',', array_keys(Catalog::GOALS))]);
        Tray::setGoal($data['goal']);

        return back();
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['qty' => 'required|integer|min:0|max:20']);
        Tray::updateQty($key, (int) $data['qty']);

        return back();
    }
}
