<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $customer = User::where('email', 'customer@easycaffe.test')->first();
        $kasir = User::where('email', 'kasir@easycaffe.test')->first();
        $cafe = Cafe::where('name', 'Toko Aku Kopi')->first();

        if (! $customer || ! $cafe) {
            // Data dasar belum ada (urutan seeder tertukar) -> jangan buat order kosong.
            return;
        }

        $this->createOrder(
            customer: $customer,
            cafe: $cafe,
            itemNames: ['Cappuccino', 'Croissant'],
            quantities: [2, 1],
            status: Order::STATUS_PENDING,
            paymentMethod: 'transfer',
            paymentStatus: Payment::STATUS_PENDING,
            handledBy: null,
        );

        $this->createOrder(
            customer: $customer,
            cafe: $cafe,
            itemNames: ['Latte', 'Tiramisu'],
            quantities: [1, 1],
            status: Order::STATUS_CONFIRMED,
            paymentMethod: 'cash',
            paymentStatus: Payment::STATUS_VERIFIED,
            handledBy: $kasir,
        );

        $this->createOrder(
            customer: $customer,
            cafe: $cafe,
            itemNames: ['Espresso', 'Cappuccino', 'Tiramisu'],
            quantities: [1, 1, 1],
            status: Order::STATUS_COMPLETED,
            paymentMethod: 'transfer',
            paymentStatus: Payment::STATUS_VERIFIED,
            handledBy: $kasir,
            promoCode: 'DISKON10',
        );

        $this->createOrder(
            customer: $customer,
            cafe: $cafe,
            itemNames: ['Croissant'],
            quantities: [1],
            status: Order::STATUS_CANCELLED,
            paymentMethod: 'transfer',
            paymentStatus: Payment::STATUS_REJECTED,
            handledBy: $kasir,
        );

        // Order pending dengan pembayaran tunai -> bahan test kasir:
        // verifikasi pembayaran -> konfirmasi -> proses -> siap -> selesai.
        $this->createOrder(
            customer: $customer,
            cafe: $cafe,
            itemNames: ['Espresso', 'Latte'],
            quantities: [2, 1],
            status: Order::STATUS_PENDING,
            paymentMethod: 'cash',
            paymentStatus: Payment::STATUS_PENDING,
            handledBy: null,
        );

        // ── Tenant kedua (Kopi Kenangan): dipakai untuk menguji isolasi data ──
        $customer2 = User::where('email', 'customer2@easycaffe.test')->first();
        $kasir2 = User::where('email', 'kasir2@easycaffe.test')->first();
        $cafe2 = Cafe::where('name', 'Kopi Kenangan')->first();

        if ($customer2 && $cafe2) {
            $this->createOrder(
                customer: $customer2,
                cafe: $cafe2,
                itemNames: ['Americano', 'Brownies'],
                quantities: [1, 2],
                status: Order::STATUS_PENDING,
                paymentMethod: 'cash',
                paymentStatus: Payment::STATUS_PENDING,
                handledBy: null,
            );

            $this->createOrder(
                customer: $customer2,
                cafe: $cafe2,
                itemNames: ['Matcha Latte'],
                quantities: [2],
                status: Order::STATUS_CONFIRMED,
                paymentMethod: 'cash',
                paymentStatus: Payment::STATUS_VERIFIED,
                handledBy: $kasir2,
            );
        }
    }

    private function createOrder(
        User $customer,
        Cafe $cafe,
        array $itemNames,
        array $quantities,
        string $status,
        string $paymentMethod,
        string $paymentStatus,
        ?User $handledBy = null,
        ?string $promoCode = null,
    ): void {
        $menuItems = MenuItem::where('cafe_id', $cafe->id)
            ->whereIn('name', $itemNames)
            ->get()
            ->keyBy('name');

        $subtotal = 0;
        $itemsData = [];

        foreach ($itemNames as $index => $name) {
            $menuItem = $menuItems->get($name);
            if (! $menuItem) {
                continue;
            }

            $quantity = $quantities[$index] ?? 1;
            $lineSubtotal = (float) $menuItem->price * $quantity;
            $subtotal += $lineSubtotal;

            $itemsData[] = [
                'menu_item_id' => $menuItem->id,
                'menu_item_name' => $menuItem->name,
                'price' => $menuItem->price,
                'quantity' => $quantity,
                'subtotal' => $lineSubtotal,
            ];
        }

        $promo = $promoCode ? Promo::where('cafe_id', $cafe->id)->where('code', $promoCode)->first() : null;
        $discount = $promo ? $promo->calculateDiscount($subtotal) : 0;
        $total = $subtotal - $discount;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $customer->id,
            'cafe_id' => $cafe->id,
            'promo_id' => $promo?->id,
            'handled_by' => $handledBy?->id,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_price' => $total,
            'status' => $status,
        ]);

        foreach ($itemsData as $item) {
            OrderItem::create(array_merge(['order_id' => $order->id], $item));
        }

        Payment::create([
            'order_id' => $order->id,
            'method' => $paymentMethod,
            'amount' => $total,
            'status' => $paymentStatus,
            'verified_by' => $paymentStatus === Payment::STATUS_VERIFIED ? $handledBy?->id : null,
            'verified_at' => $paymentStatus === Payment::STATUS_VERIFIED ? now() : null,
        ]);

        $this->seedHistory($order, $customer, $handledBy, $cafe);
    }

    /**
     * Riwayat status realistis: customer membuat -> kasir menerima -> dapur memasak
     * -> dapur siap -> kasir menyelesaikan (atau dibatalkan kasir).
     */
    private function seedHistory(Order $order, User $customer, ?User $kasir, Cafe $cafe): void
    {
        $dapur = User::where('role', User::ROLE_DAPUR)->where('cafe_id', $cafe->id)->first();

        $chain = match ($order->status) {
            Order::STATUS_CONFIRMED => [Order::STATUS_CONFIRMED],
            Order::STATUS_PROCESSING => [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING],
            Order::STATUS_READY => [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_READY],
            Order::STATUS_COMPLETED => [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_READY, Order::STATUS_COMPLETED],
            Order::STATUS_CANCELLED => [Order::STATUS_CANCELLED],
            default => [],
        };

        $actors = [
            Order::STATUS_CONFIRMED => $kasir,
            Order::STATUS_PROCESSING => $dapur,
            Order::STATUS_READY => $dapur,
            Order::STATUS_COMPLETED => $kasir,
            Order::STATUS_CANCELLED => $kasir,
        ];

        $time = now()->subMinutes((count($chain) + 1) * 7);
        $from = null;

        foreach (array_merge([Order::STATUS_PENDING], $chain) as $to) {
            $actor = $to === Order::STATUS_PENDING ? $customer : ($actors[$to] ?? null);

            (new OrderStatusHistory())->forceFill([
                'order_id' => $order->id,
                'from_status' => $from,
                'to_status' => $to,
                'changed_by' => $actor?->id,
                'note' => OrderService::STATUS_NOTES[$to] ?? null,
                'created_at' => $time,
                'updated_at' => $time,
            ])->save();

            $from = $to;
            $time = $time->copy()->addMinutes(7);
        }
    }
}
