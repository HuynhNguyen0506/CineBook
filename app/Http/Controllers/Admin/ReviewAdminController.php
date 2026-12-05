<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewAdminController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'movie_id' => 'nullable|integer|exists:movies,id',
            'status' => 'nullable|string|max:20',
            'rating' => 'nullable|integer|between:1,5',
        ]);

        $reviewStatuses = Review::query()
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        $query = Review::with('user', 'movie');

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($builder) use ($keyword) {
                $builder->where('content', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('movie', function ($movieQuery) use ($keyword) {
                        $movieQuery->where('title', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['movie_id'])) {
            $query->where('movie_id', $filters['movie_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();
        $movies = Movie::orderBy('title')->get(['id', 'title']);

        return view('admin.reviews', compact('reviews', 'movies', 'reviewStatuses'));
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate(['status' => 'required|in:approved,rejected']);
        $review->update($data + ['moderated_by' => auth()->id(), 'moderated_at' => now()]);

        return back()->with('success', 'Đã cập nhật trạng thái đánh giá.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
