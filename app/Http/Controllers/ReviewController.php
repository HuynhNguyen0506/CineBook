<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $r, Movie $movie)
    {
        $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'content' => 'required|string|max:1000']);
        $eligible = auth()->user()->bookings()->where('status', 'paid')->whereHas('showtime', fn($q) => $q->where('movie_id', $movie->id))->exists();
        if (!$eligible) return back()->with('error', 'Bạn cần có đơn vé đã thanh toán của phim này mới được đánh giá.');
        Review::updateOrCreate(['user_id' => auth()->id(), 'movie_id' => $movie->id], $d + ['status' => 'pending']);
        return back()->with('success', 'Đánh giá đã gửi và đang chờ duyệt.');
    }
}
