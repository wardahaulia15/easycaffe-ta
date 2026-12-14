<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    /**
     * Customer mengunggah bukti transfer. Status pembayaran menjadi 'pending'
     * (menunggu verifikasi kasir/owner). Boleh upload ulang jika sebelumnya ditolak.
     */
    public function submitProof(Order $order, UploadedFile $file): Payment
    {
        $payment = $order->payment;

        if (! $payment) {
            throw ValidationException::withMessages(['proof' => 'Data pembayaran tidak ditemukan.']);
        }

        if ($payment->method !== 'transfer') {
            throw ValidationException::withMessages(['proof' => 'Pesanan ini dibayar tunai, tidak perlu upload bukti.']);
        }

        if ($order->status === Order::STATUS_CANCELLED) {
            throw ValidationException::withMessages(['proof' => 'Pesanan sudah dibatalkan.']);
        }

        if ($payment->status === Payment::STATUS_VERIFIED) {
            throw ValidationException::withMessages(['proof' => 'Pembayaran sudah terverifikasi.']);
        }

        if ($payment->proof_image) {
            Storage::disk('public')->delete($payment->proof_image);
        }

        $path = $file->store('payment-proofs', 'public');

        $payment->update([
            'proof_image' => $path,
            'status' => Payment::STATUS_PENDING,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        return $payment->fresh();
    }

    /**
     * Kasir/owner memverifikasi pembayaran.
     * Transfer wajib punya bukti; tunai bisa langsung diverifikasi saat uang diterima.
     */
    public function verify(Payment $payment, User $staff): Payment
    {
        $this->assertReviewable($payment, $staff);

        if ($payment->method === 'transfer' && ! $payment->proof_image) {
            throw ValidationException::withMessages(['payment' => 'Customer belum mengupload bukti transfer.']);
        }

        $payment->update([
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $staff->id,
            'verified_at' => now(),
        ]);

        return $payment->fresh();
    }

    /**
     * Menolak bukti transfer (customer bisa upload ulang).
     */
    public function reject(Payment $payment, User $staff): Payment
    {
        $this->assertReviewable($payment, $staff);

        if ($payment->method !== 'transfer') {
            throw ValidationException::withMessages([
                'payment' => 'Pembayaran tunai tidak dapat ditolak. Batalkan pesanan jika customer tidak jadi membayar.',
            ]);
        }

        if (! $payment->proof_image) {
            throw ValidationException::withMessages(['payment' => 'Belum ada bukti transfer untuk ditolak.']);
        }

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'verified_by' => $staff->id,
            'verified_at' => now(),
        ]);

        return $payment->fresh();
    }

    private function assertReviewable(Payment $payment, User $staff): void
    {
        $payment->loadMissing('order');

        if (! $staff->isKasir() && ! $staff->isOwner()) {
            throw new AuthorizationException('Role Anda tidak berwenang memverifikasi pembayaran.');
        }

        if (! $staff->canAccessCafe((int) $payment->order->cafe_id)) {
            throw new AuthorizationException('Pembayaran ini bukan milik cafe Anda.');
        }

        if ($payment->order->status === Order::STATUS_CANCELLED) {
            throw ValidationException::withMessages(['payment' => 'Pesanan sudah dibatalkan.']);
        }

        if ($payment->status !== Payment::STATUS_PENDING) {
            throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses sebelumnya.']);
        }
    }
}
