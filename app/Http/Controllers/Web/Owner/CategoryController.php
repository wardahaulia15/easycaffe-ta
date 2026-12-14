<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends OwnerController
{
    public function index(Request $request): View
    {
        $categories = Category::with('cafe')
            ->withCount('menuItems')
            ->whereIn('cafe_id', $this->ownedCafeIds($request))
            ->orderBy('cafe_id')
            ->orderBy('name')
            ->get();

        return view('owner.categories.index', compact('categories'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        return $this->form($request, new Category());
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validated($request));

        return redirect()->route('owner.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Request $request, Category $category): View|RedirectResponse
    {
        $this->authorizeCafe($request, $category->cafe_id);

        return $this->form($request, $category);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeCafe($request, $category->cafe_id);

        $category->update($this->validated($request, $category));

        return redirect()->route('owner.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeCafe($request, $category->cafe_id);

        // Menu di kategori ini tidak ikut terhapus; kategorinya menjadi kosong (null).
        $category->delete();

        return redirect()->route('owner.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function form(Request $request, Category $category): View|RedirectResponse
    {
        $cafes = $this->ownedCafes($request);

        if ($cafes->isEmpty()) {
            return redirect()->route('owner.cafes.create')->with('error', 'Buat cafe terlebih dahulu.');
        }

        return view('owner.categories.form', compact('category', 'cafes'));
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        return $request->validate([
            'cafe_id' => ['required', 'integer', Rule::in($this->ownedCafeIds($request))],
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required', 'string', 'max:120',
                Rule::unique('categories', 'slug')
                    ->where('cafe_id', $request->input('cafe_id'))
                    ->ignore($category?->id),
            ],
        ], [
            'slug.unique' => 'Nama kategori ini sudah ada di cafe tersebut.',
        ]);
    }
}
