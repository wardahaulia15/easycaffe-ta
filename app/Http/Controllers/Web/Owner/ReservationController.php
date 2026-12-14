<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends OwnerController
{
    public function __construct(private ReservationService $reservations)
    {
    }

    public function index(Request $request): View
    {
        $owned = $this->ownedCafeIds($request);
        $status = $request->query('status');
        $cafeId = $request->query('cafe_id');
        $statuses = [Reservation::STATUS_UPCOMING, Reservation::STATUS_COMPLETED, Reservation::STATUS_CANCELLED];

        $reservations = Reservation::accessibleBy($request->user())
            ->with(['user', 'cafe'])
            ->when($status && in_array($status, $statuses, true), fn ($q) => $q->where('status', $status))
            ->when($cafeId && in_array((int) $cafeId, $owned, true), fn ($q) => $q->where('cafe_id', $cafeId))
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->limit(200)
            ->get();

        return view('owner.reservations.index', [
            'reservations' => $reservations,
            'statuses' => $statuses,
            'status' => $status,
            'cafeId' => $cafeId,
            'cafes' => $this->ownedCafes($request),
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorizeCafe($request, $reservation->cafe_id);

        $data = $request->validate(['status' => ['required', 'in:completed,cancelled']]);

        $this->reservations->updateStatusByStaff($reservation, $data['status'], $request->user());

        return back()->with('success', 'Status reservasi diperbarui.');
    }
}
