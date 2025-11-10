<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserActivity;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MarketingController extends Controller
{
    public function index()
    {
        $totalActions = UserActivity::count();

        // Top sản phẩm được xem nhiều
        $viewActivities = UserActivity::where('action', 'view_product')->get();
        $productViews = [];
        foreach ($viewActivities as $act) {
            $meta = json_decode($act->metadata, true);
            if (isset($meta['product_id'])) {
                $pid = $meta['product_id'];
                if (!isset($productViews[$pid])) {
                    $productViews[$pid] = 0;
                }
                $productViews[$pid]++;
            }
        }
        arsort($productViews);

        $topViewed = collect(array_slice($productViews, 0, 5, true))->map(function ($views, $pid) {
            $product = Product::find($pid);
            return (object) [
                'product_id'   => $pid,
                'product_name' => $product->name ?? 'SP#' . $pid,
                'views'        => $views,
            ];
        })->values(); // reset key để tránh lỗi [1]

        // Dữ liệu cho biểu đồ cột
        $chartLabels = $topViewed->pluck('product_name');
        $chartData   = $topViewed->pluck('views');

        // Hành vi thêm vào giỏ và thanh toán
        $addToCart = UserActivity::where('action', 'add_to_cart')->count();
        $checkout  = UserActivity::where('action', 'checkout')->count();
        $conversionRate = $addToCart > 0 ? round(($checkout / $addToCart) * 100, 2) : 0;

        // Dữ liệu cho biểu đồ tròn
        $conversionChart = [
            'Đã Checkout' => $checkout,
            'Bỏ giỏ hàng' => max($addToCart - $checkout, 0),
        ];

        // Top 5 user hoạt động nhiều nhất
        $topUsersQuery = UserActivity::select('user_id', DB::raw('COUNT(*) as actions'))
            ->groupBy('user_id')
            ->orderByDesc('actions')
            ->take(5)
            ->get();

        $topUsers = $topUsersQuery->map(function ($row) {
            $user = User::find($row->user_id);
            return (object) [
                'user_id' => $row->user_id,
                'actions' => (int) $row->actions,
                'user'    => $user,
            ];
        });

        // Chiến lược marketing
        $strategies = [];

        if ($conversionRate < 30 && $addToCart > 20) {
            $strategies[] = [
                'title' => '🔥 Nhắc thanh toán cho giỏ hàng chưa hoàn tất',
                'description' => "Nhiều người dùng thêm sản phẩm vào giỏ nhưng chưa checkout.",
                'recommendation' => 'Gửi email nhắc + ưu đãi 10%.'
            ];
        }

        if ($topViewed->count() > 0) {
            $top = $topViewed->first();
            $strategies[] = [
                'title' => "👀 Quảng bá sản phẩm hot: {$top->product_name}",
                'description' => "Sản phẩm này đang được xem nhiều ({$top->views} lượt).",
                'recommendation' => 'Flash sale hoặc quảng cáo Facebook/Google.'
            ];
        }

        if ($topViewed->count() > 1) {
            $secondTop = $topViewed->get(1);
            $strategies[] = [
                'title' => "💡 Upsell/Cross-sell: {$secondTop->product_name}",
                'description' => "Tận dụng sản phẩm được quan tâm để bán kèm.",
                'recommendation' => 'Combo / giảm giá mua kèm.'
            ];
        }

        if ($checkout > 30) {
            $strategies[] = [
                'title' => "🏆 Loyalty Program",
                'description' => "Nhiều đơn thành công → triển khai khách hàng thân thiết.",
                'recommendation' => 'Tích điểm, VIP, quà sinh nhật.'
            ];
        }

        return view('admin.marketing.index', compact(
            'totalActions',
            'topViewed',
            'conversionRate',
            'strategies',
            'chartLabels',
            'chartData',
            'conversionChart',
            'topUsers'
        ));
    }
}
