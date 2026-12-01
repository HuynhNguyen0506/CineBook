<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Http\Controllers\Admin\ShowtimeAdminController;
class ReviewAdminController extends Controller {public function index(){ $reviews=Review::with('user','movie')->latest()->paginate(20);return view('admin.reviews',compact('reviews'));}public function update(Review $review){$review->update(['status'=>$review->status==='approved'?'rejected':'approved']);return back()->with('success','Đã cập nhật trạng thái đánh giá.');}}
