<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservations)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $statuses = [Reservation::STATUS_UPCOMING, Reservation::STATUS_COMPLETED, Reservation::STATUS_CANCELLED];

        $reservations = Reservation::accessibleBy($request->user())
            ->with(['user', 'cafe'])
            ->when($status && in_array($status, $statuses, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->limit(100)
            ->get();

        return view('kasir.reservations.index', compact('reservations', 'status', 'statuses'));
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:completed,cancelled'],
        ]);

        abort_unless($request->user()->canAccessCafe((int) $reservation->cafe_id), 404);

        $this->reservations->updateStatusByStaff($reservation, $data['status'], $request->user());

        return back()->with('success', 'Status reservasi diperbarui.');
    }
}
