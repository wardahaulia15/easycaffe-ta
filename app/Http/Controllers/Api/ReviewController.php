<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ReviewResource;
use App\Models\Cafe;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends ApiController
{
    public function __construct(private ReviewService $reviews)
    {
    }

    public function index(Cafe $cafe): JsonResponse
    {
        $reviews = $cafe->reviews()->with('user:id,name')->latest()->get();

        return $this->ok([
            'average_rating' => $reviews->isEmpty() ? null : round((float) $reviews->avg('rating'), 1),
            'reviews_count' => $reviews->count(),
            'reviews' => ReviewResource::collection($reviews)->resolve(),
        ]);
    }

    public function store(Request $request, Cafe $cafe): JsonResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = $this->reviews->submit($request->user(), $cafe, (int) $data['rating'], $data['comment'] ?? null);
        $review->load('user:id,name');

        return $this->ok(ReviewResource::make($review)->resolve(), 'Review tersimpan.');
    }
}
