<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PromoController extends OwnerController
{
    public function index(Request $request): View
    {
        $promos = Promo::with('cafe')
            ->withCount('orders')
            ->whereIn('cafe_id', $this->ownedCafeIds($request))
            ->orderByDesc('end_date')
            ->get();

        return view('owner.promos.index', compact('promos'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        return $this->form($request, new Promo([
            'discount_type' => 'percentage',
            'min_order_amount' => 0,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        Promo::create($this->validated($request));

        return redirect()->route('owner.promos.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Request $request, Promo $promo): View|RedirectResponse
    {
        $this->authorizeCafe($request, $promo->cafe_id);

        return $this->form($request, $promo);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $this->authorizeCafe($request, $promo->cafe_id);

        $promo->update($this->validated($request, $promo));

        return redirect()->route('owner.promos.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Request $request, Promo $promo): RedirectResponse
    {
        $this->authorizeCafe($request, $promo->cafe_id);

        // Order lama yang memakai promo ini tetap aman (promo_id menjadi null, nominal diskon tersimpan).
        $promo->delete();

        return redirect()->route('owner.promos.index')->with('success', 'Promo berhasil dihapus.');
    }

    private function form(Request $request, Promo $promo): View|RedirectResponse
    {
        $cafes = $this->ownedCafes($request);

        if ($cafes->isEmpty()) {
            return redirect()->route('owner.cafes.create')->with('error', 'Buat cafe terlebih dahulu sebelum membuat promo.');
        }

        return view('owner.promos.form', compact('promo', 'cafes'));
    }

    private function validated(Request $request, ?Promo $promo = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'cafe_id' => ['required', 'integer', Rule::in($this->ownedCafeIds($request))],
            'code' => [
                'required', 'string', 'max:50', 'alpha_dash',
                Rule::unique('promos', 'code')->where('cafe_id', $request->input('cafe_id'))->ignore($promo?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ], [
            'code.unique' => 'Kode promo ini sudah dipakai di cafe tersebut.',
        ]);

        if ($data['discount_type'] === 'percentage' && (float) $data['discount_value'] > 100) {
            throw ValidationException::withMessages(['discount_value' => 'Diskon persen tidak boleh lebih dari 100.']);
        }

        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
