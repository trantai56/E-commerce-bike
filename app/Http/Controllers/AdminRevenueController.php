<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminRevenueController extends Controller
{
    public function index()
    {
        $paid = ['paid', 'delivered']; // trạng thái tính doanh thu

        /* 1) Tổng doanh thu */
        $totalRevenue = Order::whereIn('status', $paid)->sum('total_amount');

        /* 2) Doanh thu theo danh mục */
        $byCat = DB::table('order_items')
            ->join('orders','order_items.order_id','=','orders.id')
            ->join('products','order_items.product_id','=','products.id')
            ->leftJoin('categories','products.category_id','=','categories.id')
            ->whereIn('orders.status',$paid)
            ->selectRaw('COALESCE(categories.name, CONCAT("Danh mục #", products.category_id)) AS name')
            ->selectRaw('SUM(order_items.price * order_items.quantity) AS revenue')
            ->groupBy('name')
            ->orderByDesc('revenue')
            ->get();

        $catLabels  = $byCat->pluck('name')->toArray();
        $catRevenue = $byCat->pluck('revenue')->map(fn($v)=>(float)$v)->toArray();

        /* 3) Doanh thu theo ngày (30 ngày gần nhất) */
        $startDay = Carbon::now()->subDays(29)->startOfDay();
        $endDay   = Carbon::now()->endOfDay();

        $byDate = Order::whereIn('status',$paid)
            ->whereBetween('created_at',[$startDay,$endDay])
            ->selectRaw('DATE(created_at) d, SUM(total_amount) revenue')
            ->groupBy('d')->orderBy('d')->get()->keyBy('d');

        $revDateLabels = [];
        $revDateData   = [];
        for ($i=0; $i<30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revDateLabels[] = $d;
            $revDateData[]   = (float) ($byDate[$d]->revenue ?? 0);
        }

        /* 4) Doanh thu theo tháng (12 tháng) */
        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();
        $byMonth = Order::whereIn('status',$paid)
            ->where('created_at','>=',$startMonth)
            ->selectRaw('DATE_FORMAT(created_at,"%Y-%m") ym, SUM(total_amount) revenue')
            ->groupBy('ym')->orderBy('ym')->get()->keyBy('ym');

        $revMonthLabels = [];
        $revMonthData   = [];
        for ($i=0; $i<12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $revMonthLabels[] = $m->format('m/Y');
            $revMonthData[]   = (float) ($byMonth[$key]->revenue ?? 0);
        }

        /* 5) Doanh thu theo năm */
        $byYear = Order::whereIn('status',$paid)
            ->selectRaw('YEAR(created_at) y, SUM(total_amount) revenue')
            ->groupBy('y')->orderBy('y')->get();

        $revYearLabels = $byYear->pluck('y')->toArray();
        $revYearData   = $byYear->pluck('revenue')->map(fn($v)=>(float)$v)->toArray();

        /* 6) Doanh thu theo phương thức thanh toán */
$payment = Order::whereIn('status', $paid)
    ->selectRaw('payment_method, SUM(total_amount) as revenue')
    ->groupBy('payment_method')
    ->get();

$paymentLabels = [];
$paymentData   = [];

foreach ($payment as $p) {
    $label = match ($p->payment_method) {
        'cod'  => 'Thanh toán khi nhận hàng (COD)',
        'momo' => 'Momo',
        default => 'Khác',
    };
    $paymentLabels[] = $label;
    $paymentData[]   = (float) $p->revenue;
}


        /* 7) Doanh thu theo tháng để làm bảng chi tiết */
        $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->whereIn('status',$paid)
            ->groupBy('month')
            ->pluck('total','month');

        /* 8) Sản phẩm đã bán theo tháng */
        $monthlyProducts = Order::whereIn('status',$paid)
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->selectRaw('MONTH(orders.created_at) as month, SUM(order_items.quantity) as total_qty')
            ->groupBy('month')
            ->pluck('total_qty','month');

        return view('admin.revenue.index', compact(
    'totalRevenue',
    'monthlyRevenue',
    'monthlyProducts',
    'catLabels',
    'catRevenue',
    'revDateLabels',
    'revDateData',
    'revMonthLabels',
    'revMonthData',
    'revYearLabels',
    'revYearData',
    'paymentLabels',   // ✅ đúng biến
    'paymentData'      // ✅ đúng biến
));

    }
}
