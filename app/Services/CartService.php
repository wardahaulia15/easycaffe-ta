<?php

namespace App\Services;

use App\Models\Cafe;
use App\Models\MenuItem;
use Illuminate\Validation\ValidationException;

/**
 * Keranjang belanja berbasis session — hanya dipakai oleh Web.
 * (Flutter Mobile menyimpan keranjang di sisi aplikasi lalu mengirim
 * daftar item langsung ke OrderService lewat REST API.)
 *
 * Aturan: satu keranjang = satu cafe, karena satu order terikat ke satu cafe.
 */
class CartService
{
    private const KEY = 'cart';

    private function raw(): array
    {
        return session(self::KEY, ['cafe_id' => null, 'items' => []]);
    }

    public function isEmpty(): bool
    {
        return empty($this->raw()['items']);
    }

    public function add(MenuItem $menuItem, int $quantity): void
    {
        if (! $menuItem->is_available) {
            throw ValidationException::withMessages(['cart' => "Menu \"{$menuItem->name}\" sedang tidak tersedia."]);
        }

        $cart = $this->raw();

        if (! empty($cart['items']) && (int) $cart['cafe_id'] !== (int) $menuItem->cafe_id) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang berisi menu dari cafe lain. Kosongkan keranjang dulu sebelum memesan dari cafe berbeda.',
            ]);
        }

        $cart['cafe_id'] = $menuItem->cafe_id;
        $current = $cart['items'][$menuItem->id] ?? 0;
        $cart['items'][$menuItem->id] = min($current + $quantity, 99);

        session([self::KEY => $cart]);
    }

    public function update(int $menuItemId, int $quantity): void
    {
        $cart = $this->raw();

        if (! isset($cart['items'][$menuItemId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart['items'][$menuItemId]);
        } else {
            $cart['items'][$menuItemId] = min($quantity, 99);
        }

        if (empty($cart['items'])) {
            $cart['cafe_id'] = null;
        }

        session([self::KEY => $cart]);
    }

    public function remove(int $menuItemId): void
    {
        $this->update($menuItemId, 0);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * @return array<int,int> [menu_item_id => quantity]
     */
    public function items(): array
    {
        return $this->raw()['items'];
    }

    public function cafe(): ?Cafe
    {
        $cafeId = $this->raw()['cafe_id'];

        return $cafeId ? Cafe::find($cafeId) : null;
    }

    /**
     * Detail keranjang untuk ditampilkan: baris item + total.
     *
     * @return array{cafe: ?Cafe, lines: \Illuminate\Support\Collection, subtotal: float, count: int}
     */
    public function detail(): array
    {
        $items = $this->items();
        $menuItems = MenuItem::whereIn('id', array_keys($items))->get()->keyBy('id');

        $lines = collect();
        $subtotal = 0.0;
        $count = 0;

        foreach ($items as $id => $qty) {
            $menuItem = $menuItems->get($id);
            if (! $menuItem) {
                continue;
            }
            $lineTotal = (float) $menuItem->price * $qty;
            $subtotal += $lineTotal;
            $count += $qty;
            $lines->push([
                'menu_item' => $menuItem,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ]);
        }

        return [
            'cafe' => $this->cafe(),
            'lines' => $lines,
            'subtotal' => $subtotal,
            'count' => $count,
        ];
    }
}
