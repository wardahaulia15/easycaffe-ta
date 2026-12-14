<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends OwnerController
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'cafe_id' => ['nullable', 'integer'],
        ]);

        $owned = $this->ownedCafeIds($request);
        $from = $data['from'] ?? null;
        $to = $data['to'] ?? null;
        $cafeId = $data['cafe_id'] ?? null;

        $transactions = Payment::accessibleBy($request->user())
            ->with(['order.user', 'order.cafe', 'verifiedBy'])
            ->where('status', Payment::STATUS_VERIFIED)
            ->when($cafeId && in_array((int) $cafeId, $owned, true), fn ($q) => $q->whereHas('order', fn ($o) => $o->where('cafe_id', $cafeId)))
            ->when($from, fn ($q) => $q->whereDate('verified_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('verified_at', '<=', $to))
            ->orderByDesc('verified_at')
            ->limit(300)
            ->get();

        return view('owner.transactions.index', [
            'transactions' => $transactions,
            'total' => $transactions->sum('amount'),
            'from' => $from,
            'to' => $to,
            'cafeId' => $cafeId,
            'cafes' => $this->ownedCafes($request),
        ]);
    }
}
