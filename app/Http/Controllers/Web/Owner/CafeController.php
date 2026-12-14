<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Cafe;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CafeController extends OwnerController
{
    public function __construct(private ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $cafes = Cafe::where('owner_id', $request->user()->id)
            ->withCount(['menuItems', 'orders', 'staff'])
            ->orderBy('name')
            ->get();

        return view('owner.cafes.index', compact('cafes'));
    }

    public function create(): View
    {
        return view('owner.cafes.form', ['cafe' => new Cafe(['opening_hours' => '08.00 - 22.00'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['owner_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'cafes');
        }

        Cafe::create($data);

        return redirect()->route('owner.cafes.index')->with('success', 'Cafe berhasil dibuat.');
    }

    public function edit(Request $request, Cafe $cafe): View
    {
        $this->authorizeCafe($request, $cafe->id);

        return view('owner.cafes.form', compact('cafe'));
    }

    public function update(Request $request, Cafe $cafe): RedirectResponse
    {
        $this->authorizeCafe($request, $cafe->id);

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->images->deleteIfLocal($cafe->image);
            $data['image'] = $this->images->store($request->file('image'), 'cafes');
        }

        $cafe->update($data);

        return redirect()->route('owner.cafes.index')->with('success', 'Cafe berhasil diperbarui.');
    }

    public function destroy(Request $request, Cafe $cafe): RedirectResponse
    {
        $this->authorizeCafe($request, $cafe->id);

        if ($cafe->orders()->exists() || $cafe->reservations()->exists()) {
            throw ValidationException::withMessages([
                'cafe' => 'Cafe ini sudah memiliki pesanan/reservasi sehingga tidak dapat dihapus.',
            ]);
        }

        $this->images->deleteIfLocal($cafe->image);
        $cafe->delete();

        return redirect()->route('owner.cafes.index')->with('success', 'Cafe berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['image']);
        $data['opening_hours'] = $data['opening_hours'] ?? '08.00 - 22.00';

        return $data;
    }
}
