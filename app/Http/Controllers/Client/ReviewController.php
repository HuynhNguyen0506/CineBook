<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::query()
            ->where('reviews.status', 'approved')
            ->whereNotExists(function ($newerReviews) {
                $newerReviews->selectRaw('1')
                    ->from('reviews as newer_reviews')
                    ->whereColumn('newer_reviews.movie_id', 'reviews.movie_id')
                    ->where('newer_reviews.status', 'approved')
                    ->where(function ($query) {
                        $query->whereColumn('newer_reviews.created_at', '>', 'reviews.created_at')
                            ->orWhere(function ($query) {
                                $query->whereColumn('newer_reviews.created_at', '=', 'reviews.created_at')
                                    ->whereColumn('newer_reviews.id', '>', 'reviews.id');
                            });
                    });
            })
            ->with(['user', 'movie'])
            ->orderByDesc('reviews.created_at')
            ->orderByDesc('reviews.id')
            ->paginate(20);

        return view('client.reviews.index', compact('reviews'));
    }

    public function store(Request $r, Movie $movie)
    {
        $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'content' => 'required|string|max:1000']);
        $eligible = auth()->user()->bookings()
            ->where('payment_status', 'paid')
            ->whereHas('showtime', fn ($query) => $query->where('movie_id', $movie->id))
            ->exists();
        if (!$eligible) return back()->with('error', 'Bạn cần có đơn vé đã thanh toán của phim này mới được đánh giá.');
        Review::updateOrCreate(['user_id' => auth()->id(), 'movie_id' => $movie->id], $d + ['status' => 'pending']);
        return back()->with('success', 'Đánh giá đã gửi và đang chờ duyệt.');
    }
}
