<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Transaksi = pembayaran yang sudah terverifikasi.
     * Filter opsional berdasarkan tanggal verifikasi.
     */
    public function index(Request $request): View
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $data['from'] ?? null;
        $to = $data['to'] ?? null;

        $transactions = Payment::accessibleBy($request->user())
            ->with(['order.user', 'order.cafe', 'verifiedBy'])
            ->where('status', Payment::STATUS_VERIFIED)
            ->when($from, fn ($q) => $q->whereDate('verified_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('verified_at', '<=', $to))
            ->orderByDesc('verified_at')
            ->limit(200)
            ->get();

        return view('kasir.transactions.index', [
            'transactions' => $transactions,
            'total' => $transactions->sum('amount'),
            'from' => $from,
            'to' => $to,
        ]);
    }
}
