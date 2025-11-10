<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        // Các ảnh tin tức (hardcode hoặc có thể lấy từ DB sau này)
        $banners = [
            asset('storage/products/banner2.jpg'),
        asset('storage/products/banner2.jpg'),
        asset('storage/products/banner2.jpg'),
        ];

        // Lấy tất cả voucher admin đã thêm
        $coupons = Coupon::latest()->get();

        return view('news.index', compact('banners', 'coupons'));
    }
}
