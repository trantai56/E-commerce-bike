<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\UserActivity; // thêm để log hành vi

class CartController extends Controller
{
    // Lấy giỏ của user, nếu chưa có thì tạo mới
    private function getUserCart(): Cart
    {
        return Cart::with('items.product')
                   ->firstOrCreate(['user_id' => Auth::id()]);
    }

    /** Hiển thị giỏ hàng */
    public function index()
    {
        $cart  = $this->getUserCart();
        $items = $cart->items;

        $totalQty  = $items->sum('quantity');
        $totalCost = $items->sum(fn($i) => $i->quantity * $i->price);

        // Lấy 5 đơn hàng gần nhất của user
        $recentOrders = Order::where('user_id', Auth::id())
                             ->latest()
                             ->take(5)
                             ->get();

        return view('cart.index', compact('cart', 'items', 'totalQty', 'totalCost', 'recentOrders'));
    }

    /** Thêm sản phẩm vào giỏ */
    public function add(Product $product)
    {
        $cart = $this->getUserCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => 1,
                'price'      => (float) $product->price,
            ]);
        }

        // --- Log hành vi add_to_cart ---
        UserActivity::create([
            'user_id'  => Auth::id(),
            'action'   => 'add_to_cart',
            'metadata' => json_encode([
                'product_id' => $product->id,
                'quantity'   => 1
            ]),
        ]);

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    /** Cập nhật số lượng sản phẩm */
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = $this->getUserCart();
        $item = $cart->items()->where('id', $id)->first();

        if ($item) {
            $item->update(['quantity' => (int) $request->quantity]);

            // Log hành vi update_cart
            UserActivity::create([
                'user_id'  => Auth::id(),
                'action'   => 'update_cart',
                'metadata' => json_encode([
                    'product_id' => $item->product_id,
                    'quantity'   => $request->quantity
                ]),
            ]);
        }

        return back()->with('success', 'Đã cập nhật số lượng.');
    }

    /** Xóa 1 sản phẩm khỏi giỏ */
    public function remove($id)
    {
        $cart = $this->getUserCart();
        $item = $cart->items()->where('id', $id)->first();

        if ($item) {
            $cart->items()->where('id', $id)->delete();

            // Log hành vi remove_cart
            UserActivity::create([
                'user_id'  => Auth::id(),
                'action'   => 'remove_from_cart',
                'metadata' => json_encode(['product_id' => $item->product_id]),
            ]);
        }

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    /** Xóa toàn bộ giỏ hàng */
    public function clear()
    {
        $cart = $this->getUserCart();
        foreach ($cart->items as $item) {
            // Log từng sản phẩm bị xóa
            UserActivity::create([
                'user_id'  => Auth::id(),
                'action'   => 'remove_from_cart',
                'metadata' => json_encode(['product_id' => $item->product_id]),
            ]);
        }

        $cart->items()->delete();

        return back()->with('success', 'Đã làm trống giỏ hàng.');
    }
}
