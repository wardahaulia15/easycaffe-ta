<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MenuItemResource;
use App\Models\Cafe;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends ApiController
{
    /**
     * Menu satu cafe. Filter opsional: ?category=slug &q=nama
     */
    public function index(Request $request, Cafe $cafe): JsonResponse
    {
        $category = $request->query('category');
        $search = trim((string) $request->query('q', ''));

        $items = MenuItem::with('category')
            ->where('cafe_id', $cafe->id)
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return $this->ok(MenuItemResource::collection($items)->resolve());
    }

    public function show(MenuItem $menuItem): JsonResponse
    {
        $menuItem->load('category');

        return $this->ok(MenuItemResource::make($menuItem)->resolve());
    }
}
