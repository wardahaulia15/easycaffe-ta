<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Category;
use App\Models\MenuItem;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MenuItemController extends OwnerController
{
    public function __construct(private ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $owned = $this->ownedCafeIds($request);
        $cafeId = $request->query('cafe_id');
        $categoryId = $request->query('category_id');
        $search = trim((string) $request->query('q', ''));

        $items = MenuItem::with(['cafe', 'category'])
            ->whereIn('cafe_id', $owned)
            ->when($cafeId && in_array((int) $cafeId, $owned, true), fn ($q) => $q->where('cafe_id', $cafeId))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('cafe_id')
            ->orderBy('name')
            ->limit(300)
            ->get();

        return view('owner.menu-items.index', [
            'items' => $items,
            'cafes' => $this->ownedCafes($request),
            'categories' => Category::with('cafe')->whereIn('cafe_id', $owned)->orderBy('name')->get(),
            'cafeId' => $cafeId,
            'categoryId' => $categoryId,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        return $this->form($request, new MenuItem(['is_available' => true, 'is_recommended' => false]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'menu');
        }

        MenuItem::create($data);

        return redirect()->route('owner.menu-items.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Request $request, MenuItem $menuItem): View|RedirectResponse
    {
        $this->authorizeCafe($request, $menuItem->cafe_id);

        return $this->form($request, $menuItem);
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $this->authorizeCafe($request, $menuItem->cafe_id);

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->images->deleteIfLocal($menuItem->image);
            $data['image'] = $this->images->store($request->file('image'), 'menu');
        }

        $menuItem->update($data);

        return redirect()->route('owner.menu-items.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $this->authorizeCafe($request, $menuItem->cafe_id);

        if ($menuItem->orderItems()->exists()) {
            throw ValidationException::withMessages([
                'menu' => 'Menu ini sudah pernah dipesan sehingga tidak dapat dihapus. Ubah statusnya menjadi "tidak tersedia" saja.',
            ]);
        }

        $this->images->deleteIfLocal($menuItem->image);
        $menuItem->delete();

        return redirect()->route('owner.menu-items.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function form(Request $request, MenuItem $item): View|RedirectResponse
    {
        $cafes = $this->ownedCafes($request);

        if ($cafes->isEmpty()) {
            return redirect()->route('owner.cafes.create')->with('error', 'Buat cafe terlebih dahulu sebelum menambah menu.');
        }

        return view('owner.menu-items.form', [
            'item' => $item,
            'cafes' => $cafes,
            'categories' => Category::with('cafe')->whereIn('cafe_id', $this->ownedCafeIds($request))->orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'cafe_id' => ['required', 'integer', Rule::in($this->ownedCafeIds($request))],
            // Kategori harus milik cafe yang sama dengan menu.
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('cafe_id', $request->input('cafe_id'))],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.exists' => 'Kategori yang dipilih bukan milik cafe tersebut.',
        ]);

        unset($data['image']);
        $data['is_available'] = $request->boolean('is_available');
        $data['is_recommended'] = $request->boolean('is_recommended');

        return $data;
    }
}
