<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewAdminController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user', 'movie')->latest()->paginate(20);

        return view('admin.reviews', compact('reviews'));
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
