<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private ReviewService $reviews)
    {
    }

    /**
     * Satu customer = satu review per cafe. Submit ulang akan memperbarui review lama.
     */
    public function store(Request $request, Cafe $cafe): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->reviews->submit($request->user(), $cafe, (int) $data['rating'], $data['comment'] ?? null);

        return redirect()->route('customer.cafes.show', $cafe)->with('success', 'Terima kasih, review Anda tersimpan.');
    }
}
