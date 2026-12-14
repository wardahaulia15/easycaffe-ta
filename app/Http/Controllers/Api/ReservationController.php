<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends ApiController
{
    public function __construct(private ReservationService $reservations)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $reservations = Reservation::with('cafe:id,name')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->get();

        return $this->ok(ReservationResource::collection($reservations)->resolve());
    }

    public function show(Request $request, Reservation $reservation): JsonResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);

        $reservation->load('cafe:id,name');

        return $this->ok(ReservationResource::make($reservation)->resolve());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cafe_id' => ['required', 'integer', 'exists:cafes,id'],
            'number_of_people' => ['required', 'integer', 'min:1', 'max:' . ReservationService::MAX_PEOPLE],
            'reservation_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation = $this->reservations->create($request->user(), $data)->load('cafe:id,name');

        return $this->created(ReservationResource::make($reservation)->resolve(), 'Reservasi berhasil dibuat.');
    }

    public function cancel(Request $request, Reservation $reservation): JsonResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);

        $reservation = $this->reservations->cancelByCustomer($reservation, $request->user())->load('cafe:id,name');

        return $this->ok(ReservationResource::make($reservation)->resolve(), 'Reservasi berhasil dibatalkan.');
    }
}
