<?php

namespace App\Http\Controllers\Web\Owner;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;

/**
 * Dasar semua controller Owner: menyediakan akses ke cafe milik owner yang login
 * dan menolak (404) akses ke data cafe milik owner lain.
 */
abstract class OwnerController extends Controller
{
    /** @return int[] */
    protected function ownedCafeIds(Request $request): array
    {
        return $request->user()->accessibleCafeIds();
    }

    protected function ownedCafes(Request $request)
    {
        return Cafe::where('owner_id', $request->user()->id)->orderBy('name')->get();
    }

    protected function authorizeCafe(Request $request, ?int $cafeId): void
    {
        abort_unless($cafeId !== null && $request->user()->canAccessCafe($cafeId), 404);
    }
}
