<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index()
    {
        // Tổng số đơn hàng
        $totalOrders = DB::table('orders')->count();

        // Tổng số khách hàng
        $totalCustomers = DB::table('users')->where('role', 'customer')->count();

        // Doanh thu theo danh mục (chỉ tính đơn Delivered)
        $categoryRevenue = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'Delivered')
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('categories.name')
            ->get();

        // Doanh thu theo ngày (chỉ tính Delivered)
        $revenueByDate = DB::table('orders')
            ->where('status', 'Delivered')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();

        // Doanh thu theo tháng (chỉ tính Delivered)
        $revenueByMonth = DB::table('orders')
            ->where('status', 'Delivered')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Doanh thu theo năm (chỉ tính Delivered)
        $revenueByYear = DB::table('orders')
            ->where('status', 'Delivered')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy(DB::raw('YEAR(created_at)'))
            ->orderBy('year')
            ->get();

        return view('admin.reports.index', compact(
            'totalOrders',
            'totalCustomers',
            'categoryRevenue',
            'revenueByDate',
            'revenueByMonth',
            'revenueByYear'
        ));
    }
}
