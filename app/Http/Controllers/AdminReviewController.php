<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    // Danh sách tất cả review
    public function index()
    {
        $reviews = Review::with(['user','product','order'])
                        ->latest()
                        ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    // Form trả lời review
    public function edit(Review $review)
    {
        return view('admin.reviews.reply', compact('review'));
    }

    // Lưu trả lời
    public function update(Request $request, Review $review)
    {
        $request->validate([
            'admin_reply' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'admin_reply' => $request->admin_reply,
        ]);

        return redirect()->route('admin.reviews.index')->with('success','Đã trả lời đánh giá!');
    }

    // Xóa review
    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success','Đã xóa đánh giá!');
    }
}
