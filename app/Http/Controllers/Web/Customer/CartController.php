<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index(): View
    {
        $cart = $this->cart->detail();

        return view('customer.cart.index', compact('cart'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $menuItem = MenuItem::findOrFail($data['menu_item_id']);
        $this->cart->add($menuItem, (int) $data['quantity']);

        return back()->with('success', "\"{$menuItem->name}\" ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $menuItemId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($menuItemId, (int) $data['quantity']);

        return redirect()->route('customer.cart.index')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $menuItemId): RedirectResponse
    {
        $this->cart->remove($menuItemId);

        return redirect()->route('customer.cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('customer.cart.index')->with('success', 'Keranjang dikosongkan.');
    }
}
