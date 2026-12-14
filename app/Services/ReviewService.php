<?php

namespace App\Services;

use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    /**
     * Satu customer = satu review per cafe. Submit ulang memperbarui review lama.
     */
    public function submit(User $user, Cafe $cafe, int $rating, ?string $comment): Review
    {
        return Review::updateOrCreate(
            ['cafe_id' => $cafe->id, 'user_id' => $user->id],
            ['rating' => $rating, 'comment' => $comment]
        );
    }
}
