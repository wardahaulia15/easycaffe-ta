<?php

namespace App\Services;

use App\Models\Cafe;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ReportService
{
    public const PERIODS = ['today', 'week', 'month', 'custom'];
    public const MAX_RANGE_DAYS = 366;
    private const FILL_DAYS_LIMIT = 93; // tampilkan hari tanpa transaksi hanya jika rentang <= 93 hari

    /**
     * Ubah pilihan periode menjadi rentang tanggal.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string} [dari, sampai, label]
     */
    public function resolvePeriod(string $period, ?string $from = null, ?string $to = null): array
    {
        $today = Carbon::today();

        switch ($period) {
            case 'today':
                return [$today->copy(), $today->copy(), 'Hari ini'];

            case 'week':
                return [$today->copy()->startOfWeek(), $today->copy(), 'Minggu ini'];

            case 'custom':
                $start = Carbon::parse($from)->startOfDay();
                $end = Carbon::parse($to)->startOfDay();

                if ($end->lt($start)) {
                    throw ValidationException::withMessages(['to' => 'Tanggal akhir tidak boleh sebelum tanggal awal.']);
                }

                if ($start->diffInDays($end) > self::MAX_RANGE_DAYS) {
                    throw ValidationException::withMessages(['to' => 'Rentang tanggal maksimal ' . self::MAX_RANGE_DAYS . ' hari.']);
                }

                return [$start, $end, 'Custom'];

            case 'month':
            default:
                return [$today->copy()->startOfMonth(), $today->copy(), 'Bulan ini'];
        }
    }

    /**
     * Susun laporan untuk seluruh cafe milik $owner (atau satu cafe jika $cafeId diisi).
     * Definisi:
     *  - Transaksi / pendapatan : pembayaran berstatus verified, berdasarkan tanggal verifikasi
     *  - Pesanan                : order yang dibuat pada rentang tersebut (semua status)
     *  - Reservasi              : berdasarkan tanggal reservasi
     *  - Menu terlaris          : dari order yang tidak dibatalkan, berdasarkan tanggal order
     */
    public function build(User $owner, Carbon $from, Carbon $to, ?int $cafeId = null): array
    {
        $cafeIds = $owner->accessibleCafeIds();
        if ($cafeId !== null) {
            $cafeIds = in_array($cafeId, $cafeIds, true) ? [$cafeId] : [];
        }

        $start = $from->copy()->startOfDay();
        $end = $to->copy()->endOfDay();

        $payments = Payment::where('status', Payment::STATUS_VERIFIED)
            ->whereBetween('verified_at', [$start, $end])
            ->whereHas('order', fn ($q) => $q->whereIn('cafe_id', $cafeIds))
            ->with('order:id,cafe_id,discount_amount')
            ->get();

        $orders = Order::whereIn('cafe_id', $cafeIds)
            ->whereBetween('created_at', [$start, $end])
            ->get(['id', 'cafe_id', 'status']);

        $reservations = Reservation::whereIn('cafe_id', $cafeIds)
            ->whereBetween('reservation_date', [$start->toDateString(), $end->toDateString()])
            ->get(['id', 'cafe_id', 'status']);

        $revenue = (float) $payments->sum('amount');
        $transactions = $payments->count();

        $summary = [
            'transactions' => $transactions,
            'revenue' => $revenue,
            'average' => $transactions > 0 ? $revenue / $transactions : 0.0,
            'discount_total' => (float) $payments->sum(fn ($p) => (float) $p->order->discount_amount),
            'orders' => $orders->count(),
            'orders_completed' => $orders->where('status', Order::STATUS_COMPLETED)->count(),
            'reservations' => $reservations->count(),
        ];

        return [
            'from' => $from,
            'to' => $to,
            'summary' => $summary,
            'daily' => $this->dailySeries($payments, $from, $to),
            'by_method' => $this->byMethod($payments),
            'order_status' => $this->countBy($orders, Order::STATUSES),
            'reservation_status' => $this->countBy($reservations, [
                Reservation::STATUS_UPCOMING, Reservation::STATUS_COMPLETED, Reservation::STATUS_CANCELLED,
            ]),
            'per_cafe' => $this->perCafe($cafeIds, $payments, $orders, $reservations),
            'top_menu' => $this->topMenu($cafeIds, $start, $end),
        ];
    }

    private function dailySeries($payments, Carbon $from, Carbon $to)
    {
        $byDate = $payments->groupBy(fn ($p) => $p->verified_at->toDateString());

        $dates = collect();
        if ($from->diffInDays($to) <= self::FILL_DAYS_LIMIT) {
            for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
                $dates->push($d->toDateString());
            }
        } else {
            $dates = $byDate->keys()->sort()->values();
        }

        return $dates->map(function ($date) use ($byDate) {
            $rows = $byDate->get($date, collect());

            return [
                'date' => Carbon::parse($date),
                'transactions' => $rows->count(),
                'revenue' => (float) $rows->sum('amount'),
            ];
        });
    }

    private function byMethod($payments)
    {
        return collect(['cash', 'transfer'])->map(fn ($method) => [
            'method' => $method,
            'transactions' => $payments->where('method', $method)->count(),
            'revenue' => (float) $payments->where('method', $method)->sum('amount'),
        ]);
    }

    private function countBy($rows, array $statuses): array
    {
        $result = [];
        foreach ($statuses as $status) {
            $result[$status] = $rows->where('status', $status)->count();
        }

        return $result;
    }

    private function perCafe(array $cafeIds, $payments, $orders, $reservations)
    {
        return Cafe::whereIn('id', $cafeIds)->orderBy('name')->get(['id', 'name'])->map(function ($cafe) use ($payments, $orders, $reservations) {
            $cafePayments = $payments->filter(fn ($p) => (int) $p->order->cafe_id === $cafe->id);

            return [
                'cafe' => $cafe->name,
                'orders' => $orders->where('cafe_id', $cafe->id)->count(),
                'transactions' => $cafePayments->count(),
                'revenue' => (float) $cafePayments->sum('amount'),
                'reservations' => $reservations->where('cafe_id', $cafe->id)->count(),
            ];
        });
    }

    private function topMenu(array $cafeIds, Carbon $start, Carbon $end)
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.cafe_id', $cafeIds)
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('orders.created_at', [$start, $end])
            ->groupBy('order_items.menu_item_id', 'order_items.menu_item_name')
            ->selectRaw('order_items.menu_item_name as name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as revenue')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();
    }
}
