<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    // Aturan bisnis reservasi (ubah di sini jika requirement berbeda).
    public const MIN_ADVANCE_HOURS = 1;   // reservasi minimal 1 jam dari sekarang
    public const MAX_ADVANCE_DAYS = 30;   // reservasi maksimal 30 hari ke depan
    public const CANCEL_MIN_HOURS = 2;    // pembatalan minimal 2 jam sebelum jadwal
    public const MAX_PEOPLE = 20;

    /**
     * @param  array{cafe_id:int, number_of_people:int, reservation_date:string, reservation_time:string, notes?:?string}  $data
     */
    public function create(User $user, array $data): Reservation
    {
        $startsAt = Carbon::parse($data['reservation_date'] . ' ' . $data['reservation_time']);

        if ($startsAt->lt(now()->addHours(self::MIN_ADVANCE_HOURS))) {
            throw ValidationException::withMessages([
                'reservation_time' => 'Reservasi minimal ' . self::MIN_ADVANCE_HOURS . ' jam dari sekarang.',
            ]);
        }

        if ($startsAt->gt(now()->addDays(self::MAX_ADVANCE_DAYS))) {
            throw ValidationException::withMessages([
                'reservation_date' => 'Reservasi maksimal ' . self::MAX_ADVANCE_DAYS . ' hari ke depan.',
            ]);
        }

        $duplicate = Reservation::where('user_id', $user->id)
            ->where('cafe_id', $data['cafe_id'])
            ->whereDate('reservation_date', $startsAt->toDateString())
            ->where('reservation_time', $startsAt->format('H:i:s'))
            ->where('status', Reservation::STATUS_UPCOMING)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'reservation_time' => 'Anda sudah memiliki reservasi di cafe ini pada waktu yang sama.',
            ]);
        }

        return Reservation::create([
            'user_id' => $user->id,
            'cafe_id' => $data['cafe_id'],
            'number_of_people' => $data['number_of_people'],
            'reservation_date' => $startsAt->toDateString(),
            'reservation_time' => $startsAt->format('H:i:s'),
            'status' => Reservation::STATUS_UPCOMING,
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function cancelByCustomer(Reservation $reservation, User $user): Reservation
    {
        if ($reservation->user_id !== $user->id) {
            throw ValidationException::withMessages(['reservation' => 'Reservasi ini bukan milik Anda.']);
        }

        if ($reservation->status !== Reservation::STATUS_UPCOMING) {
            throw ValidationException::withMessages(['reservation' => 'Hanya reservasi berstatus upcoming yang dapat dibatalkan.']);
        }

        if ($reservation->starts_at->lt(now()->addHours(self::CANCEL_MIN_HOURS))) {
            throw ValidationException::withMessages([
                'reservation' => 'Pembatalan hanya bisa dilakukan minimal ' . self::CANCEL_MIN_HOURS . ' jam sebelum jadwal.',
            ]);
        }

        $reservation->update(['status' => Reservation::STATUS_CANCELLED]);

        return $reservation->fresh();
    }

    /**
     * Staf (kasir/owner) mengubah status reservasi: upcoming -> completed / cancelled.
     * 'completed' hanya boleh jika tanggal reservasi sudah hari ini atau lewat.
     */
    public function updateStatusByStaff(Reservation $reservation, string $newStatus, User $staff): Reservation
    {
        if (! $staff->isKasir() && ! $staff->isOwner()) {
            throw new AuthorizationException('Role Anda tidak berwenang mengubah reservasi.');
        }

        if (! $staff->canAccessCafe((int) $reservation->cafe_id)) {
            throw new AuthorizationException('Reservasi ini bukan milik cafe Anda.');
        }

        if (! in_array($newStatus, [Reservation::STATUS_COMPLETED, Reservation::STATUS_CANCELLED], true)) {
            throw ValidationException::withMessages(['status' => 'Status tidak valid.']);
        }

        if ($reservation->status !== Reservation::STATUS_UPCOMING) {
            throw ValidationException::withMessages(['status' => 'Hanya reservasi berstatus upcoming yang dapat diubah.']);
        }

        if ($newStatus === Reservation::STATUS_COMPLETED && $reservation->reservation_date->isFuture()
            && ! $reservation->reservation_date->isToday()) {
            throw ValidationException::withMessages([
                'status' => 'Reservasi belum dapat ditandai selesai karena jadwalnya masih di masa depan.',
            ]);
        }

        $reservation->update(['status' => $newStatus]);

        return $reservation->fresh();
    }
}
