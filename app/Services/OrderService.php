<?php

namespace App\Services;

use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Alur status order yang diizinkan. Status akhir (completed, cancelled)
     * tidak bisa diubah lagi.
     */
    public const TRANSITIONS = [
        Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_CANCELLED],
        Order::STATUS_CONFIRMED => [Order::STATUS_PROCESSING, Order::STATUS_CANCELLED],
        Order::STATUS_PROCESSING => [Order::STATUS_READY, Order::STATUS_CANCELLED],
        Order::STATUS_READY => [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],
        Order::STATUS_COMPLETED => [],
        Order::STATUS_CANCELLED => [],
    ];

    /**
     * Pembagian tugas per role (owner boleh semua transisi di TRANSITIONS, hanya di cafe miliknya):
     *  - kasir : konfirmasi (setelah bayar terverifikasi), selesaikan, batalkan
     *  - dapur : memasak -> processing, lalu ready
     */
    public const STAFF_TRANSITIONS = [
        User::ROLE_KASIR => [
            Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_CANCELLED],
            Order::STATUS_CONFIRMED => [Order::STATUS_CANCELLED],
            Order::STATUS_PROCESSING => [Order::STATUS_CANCELLED],
            Order::STATUS_READY => [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],
        ],
        User::ROLE_DAPUR => [
            Order::STATUS_CONFIRMED => [Order::STATUS_PROCESSING],
            Order::STATUS_PROCESSING => [Order::STATUS_READY],
        ],
    ];

    /**
     * Keterangan alur untuk timeline (pelaku ditampilkan terpisah di tampilan).
     */
    public const STATUS_NOTES = [
        Order::STATUS_PENDING => 'Pesanan masuk',
        Order::STATUS_CONFIRMED => 'Diterima kasir dan diteruskan ke dapur',
        Order::STATUS_PROCESSING => 'Dapur mulai memasak',
        Order::STATUS_READY => 'Pesanan siap diambil',
        Order::STATUS_COMPLETED => 'Pesanan diserahkan ke customer',
        Order::STATUS_CANCELLED => 'Pesanan dibatalkan',
    ];

    public function __construct(private PromoService $promoService)
    {
    }

    /**
     * Buat order baru lengkap dengan item, promo, dan record pembayaran (pending).
     *
     * @param  array<int,int>  $items  [menu_item_id => quantity]
     */
    public function createOrder(
        User $user,
        Cafe $cafe,
        array $items,
        string $paymentMethod,
        ?string $promoCode = null,
        ?string $notes = null,
    ): Order {
        $items = array_filter($items, fn ($qty) => (int) $qty > 0);

        if (empty($items)) {
            throw ValidationException::withMessages(['items' => 'Pesanan tidak boleh kosong.']);
        }

        if (! in_array($paymentMethod, ['cash', 'transfer'], true)) {
            throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak valid.']);
        }

        $menuItems = MenuItem::where('cafe_id', $cafe->id)
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        foreach ($items as $menuItemId => $qty) {
            $menuItem = $menuItems->get($menuItemId);

            if (! $menuItem) {
                throw ValidationException::withMessages(['items' => 'Ada menu yang tidak ditemukan di cafe ini.']);
            }

            if (! $menuItem->is_available) {
                throw ValidationException::withMessages(['items' => "Menu \"{$menuItem->name}\" sedang tidak tersedia."]);
            }
        }

        $subtotal = 0.0;
        foreach ($items as $menuItemId => $qty) {
            $subtotal += (float) $menuItems[$menuItemId]->price * (int) $qty;
        }

        $promo = null;
        $discount = 0.0;
        if ($promoCode !== null && trim($promoCode) !== '') {
            $promo = $this->promoService->validateCode($cafe, $promoCode, $subtotal);
            $discount = $promo->calculateDiscount($subtotal);
        }

        $total = max($subtotal - $discount, 0);

        return DB::transaction(function () use ($user, $cafe, $items, $menuItems, $subtotal, $discount, $total, $promo, $paymentMethod, $notes) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user->id,
                'cafe_id' => $cafe->id,
                'promo_id' => $promo?->id,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_price' => $total,
                'status' => Order::STATUS_PENDING,
                'notes' => $notes,
            ]);

            foreach ($items as $menuItemId => $qty) {
                $menuItem = $menuItems[$menuItemId];
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'menu_item_name' => $menuItem->name,
                    'price' => $menuItem->price,
                    'quantity' => (int) $qty,
                    'subtotal' => (float) $menuItem->price * (int) $qty,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'amount' => $total,
                'status' => Payment::STATUS_PENDING,
            ]);

            $this->logStatus($order, null, Order::STATUS_PENDING, $user);

            return $order->load(['items', 'payment', 'cafe', 'promo']);
        });
    }

    /**
     * Customer membatalkan pesanannya sendiri.
     * Aturan: hanya boleh saat status masih 'pending' dan pembayaran belum terverifikasi.
     */
    public function cancelByCustomer(Order $order, User $user): Order
    {
        if ($order->user_id !== $user->id) {
            throw ValidationException::withMessages(['order' => 'Pesanan ini bukan milik Anda.']);
        }

        if ($order->status !== Order::STATUS_PENDING) {
            throw ValidationException::withMessages(['order' => 'Pesanan yang sudah diproses tidak dapat dibatalkan.']);
        }

        if ($order->payment && $order->payment->status === Payment::STATUS_VERIFIED) {
            throw ValidationException::withMessages(['order' => 'Pembayaran sudah terverifikasi, pesanan tidak dapat dibatalkan.']);
        }

        DB::transaction(function () use ($order, $user) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
            $this->logStatus($order, Order::STATUS_PENDING, Order::STATUS_CANCELLED, $user);
        });

        return $order->fresh();
    }

    /**
     * Status berikutnya yang boleh dipilih untuk order ini.
     *
     * @return string[]
     */
    public function allowedTransitions(Order $order, ?User $actor = null): array
    {
        if ($actor === null || $actor->isOwner()) {
            return self::TRANSITIONS[$order->status] ?? [];
        }

        return self::STAFF_TRANSITIONS[$actor->role][$order->status] ?? [];
    }

    /**
     * Staf (kasir/owner) mengubah status order.
     * Aturan: harus mengikuti alur TRANSITIONS, dan order baru boleh
     * 'confirmed' setelah pembayarannya terverifikasi.
     */
    public function updateStatus(Order $order, string $newStatus, User $staff): Order
    {
        if (! in_array($newStatus, Order::STATUSES, true)) {
            throw ValidationException::withMessages(['status' => 'Status tidak valid.']);
        }

        if (! $staff->canAccessCafe((int) $order->cafe_id)) {
            throw new AuthorizationException('Pesanan ini bukan milik cafe Anda.');
        }

        if (! in_array($newStatus, $this->allowedTransitions($order, $staff), true)) {
            throw ValidationException::withMessages([
                'status' => "Role {$staff->role} tidak dapat mengubah status \"{$order->status}\" menjadi \"{$newStatus}\".",
            ]);
        }

        $order->loadMissing('payment');

        if ($newStatus === Order::STATUS_CONFIRMED
            && (! $order->payment || $order->payment->status !== Payment::STATUS_VERIFIED)) {
            throw ValidationException::withMessages([
                'status' => 'Verifikasi pembayaran terlebih dahulu sebelum mengonfirmasi pesanan.',
            ]);
        }

        $from = $order->status;

        DB::transaction(function () use ($order, $newStatus, $staff, $from) {
            $order->update([
                'status' => $newStatus,
                'handled_by' => $order->handled_by ?? $staff->id,
            ]);
            $this->logStatus($order, $from, $newStatus, $staff);
        });

        return $order->fresh(['items', 'payment', 'cafe', 'user']);
    }

    /**
     * Catat perubahan status (dipakai untuk timeline "siapa mengubah apa & kapan").
     */
    private function logStatus(Order $order, ?string $from, string $to, ?User $actor): void
    {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => $actor?->id,
            'note' => self::STATUS_NOTES[$to] ?? null,
        ]);
    }
}
