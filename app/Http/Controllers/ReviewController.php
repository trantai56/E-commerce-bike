<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
{
    if ($order->user_id !== Auth::id()) {
        return back()->with('error', 'Bạn không thể đánh giá đơn hàng này.');
    }

    if (!in_array($order->status, ['paid', 'delivered'])) {
        return back()->with('error', 'Bạn chỉ có thể đánh giá khi đơn hàng đã thanh toán.');
    }

    if ($order->orderItems->isEmpty()) {
        return back()->with('error', 'Đơn hàng này không có sản phẩm để đánh giá.');
    }

    $reviews = $request->input('reviews', []);

    DB::transaction(function () use ($order, $reviews) {
        foreach ($reviews as $productId => $data) {
            $inOrder = $order->orderItems->where('product_id', $productId)->first();
            if (!$inOrder) continue;

            $review = Review::where('user_id', Auth::id())
                ->where('order_id', $order->id)
                ->where('product_id', $productId)
                ->first();

            if ($review) {
                // ✅ Update cả số sao + comment
                $review->update([
                    'rating'  => intval($data['rating'] ?? $review->rating),
                    'comment' => $data['comment'] ?? $review->comment,
                ]);
            } else {
                if (!empty($data['rating'])) {
                    Review::create([
                        'user_id'    => Auth::id(),
                        'order_id'   => $order->id,
                        'product_id' => $productId,
                        'rating'     => intval($data['rating']),
                        'comment'    => $data['comment'] ?? null,
                    ]);
                }
            }
        }
    });

    return back()->with('success', 'Đánh giá của bạn đã được lưu!');
}

}
