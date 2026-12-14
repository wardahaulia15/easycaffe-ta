<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CafeResource;
use App\Http\Resources\CategoryResource;
use App\Models\Cafe;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CafeController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $cafes = Cafe::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return $this->ok(CafeResource::collection($cafes)->resolve());
    }

    public function show(Cafe $cafe): JsonResponse
    {
        $cafe->loadAvg('reviews', 'rating')->loadCount('reviews');

        $categories = Category::where('cafe_id', $cafe->id)
            ->whereHas('menuItems')
            ->orderBy('name')
            ->get();

        return $this->ok(array_merge(
            CafeResource::make($cafe)->resolve(),
            ['categories' => CategoryResource::collection($categories)->resolve()]
        ));
    }
}
