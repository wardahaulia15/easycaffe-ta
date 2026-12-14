<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CafeController extends Controller
{
    public function index(Request $request): View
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

        return view('customer.cafes.index', compact('cafes', 'search'));
    }

    public function show(Request $request, Cafe $cafe): View
    {
        $categories = Category::whereHas('menuItems', fn ($q) => $q->where('cafe_id', $cafe->id))
            ->orderBy('name')
            ->get();

        $activeCategory = $request->query('category');

        $menuItems = MenuItem::with('category')
            ->where('cafe_id', $cafe->id)
            ->when($activeCategory, function ($query) use ($activeCategory) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
            })
            ->orderBy('name')
            ->get();

        $reviews = $cafe->reviews()->with('user')->latest()->get();
        $averageRating = $reviews->avg('rating');
        $myReview = $reviews->firstWhere('user_id', $request->user()->id);

        return view('customer.cafes.show', compact(
            'cafe', 'categories', 'activeCategory', 'menuItems', 'reviews', 'averageRating', 'myReview'
        ));
    }

    public function showMenu(Cafe $cafe, MenuItem $menuItem): View
    {
        abort_unless($menuItem->cafe_id === $cafe->id, 404);

        $menuItem->load('category');

        return view('customer.cafes.menu', compact('cafe', 'menuItem'));
    }
}
