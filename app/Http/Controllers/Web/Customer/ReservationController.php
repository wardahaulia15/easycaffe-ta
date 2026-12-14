<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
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
        $reservations = Reservation::with('cafe')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->get();

        return view('customer.reservations.index', compact('reservations'));
    }

    public function create(Request $request): View
    {
        $cafes = Cafe::orderBy('name')->get();
        $selectedCafeId = (int) $request->query('cafe_id', 0);

        return view('customer.reservations.create', [
            'cafes' => $cafes,
            'selectedCafeId' => $selectedCafeId,
            'maxPeople' => ReservationService::MAX_PEOPLE,
            'minHours' => ReservationService::MIN_ADVANCE_HOURS,
            'maxDays' => ReservationService::MAX_ADVANCE_DAYS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cafe_id' => ['required', 'integer', 'exists:cafes,id'],
            'number_of_people' => ['required', 'integer', 'min:1', 'max:' . ReservationService::MAX_PEOPLE],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->reservations->create($request->user(), $data);

        return redirect()->route('customer.reservations.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);

        $this->reservations->cancelByCustomer($reservation, $request->user());

        return redirect()->route('customer.reservations.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
