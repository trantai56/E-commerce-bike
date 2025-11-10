@extends('layouts.app')

@section('title', 'Báo cáo')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Báo cáo hệ thống</h1>

    {{-- Tổng quan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 border border-primary" style="background: linear-gradient(135deg, #4ae5e8ff 0%, #93b4e3ff 100%);">
                <div class="card-body text-center">
                    <h6 class="text-muted">Tổng số đơn hàng</h6>
                    <h3 class="fw-bold text-primary">{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 border border-primary" style="background: linear-gradient(135deg, #4ae5e8ff 0%, #93b4e3ff 100%);">
                <div class="card-body text-center">
                    <h6 class="text-muted">Tổng số khách hàng</h6>
                    <h3 class="fw-bold text-primary">{{ $totalCustomers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
    <div class="card shadow-sm h-100 rounded-4 border border-primary" style="background: linear-gradient(135deg, #4ae5e8ff 0%, #93b4e3ff 100%);">
        <div class="card-body text-center">
            <h6 class="text-muted">Tổng doanh thu </h6>
            <h3 class="fw-bold text-danger">
                {{ number_format($revenueByYear->sum('total_revenue'), 0, ',', '.') }} VND
            </h3>
        </div>
    </div>
</div>


    </div>

    <div class="row">
    {{-- Doanh thu theo danh mục --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white fw-bold">
                Doanh thu theo danh mục 
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Danh mục</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categoryRevenue as $revenue)
                            <tr>
                                <td>{{ $revenue->category_name }}</td>
                                <td class="fw-semibold text-end">
                                    {{ number_format((float) $revenue->total_revenue, 0, ',', '.') }} VND
                                </td>
                            </tr>
                        @endforeach
                        {{-- Hàng tổng --}}
                        <tr class="table-secondary fw-bold">
                            <td>Tổng</td>
                            <td class="text-end">
                                {{ number_format((float) $categoryRevenue->sum('total_revenue'), 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Doanh thu theo ngày --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white fw-bold">
                Doanh thu theo ngày 
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($revenueByDate as $revenue)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($revenue->date)->format('d/m/Y') }}</td>
                                <td class="fw-semibold text-end">
                                    {{ number_format((float) $revenue->total_revenue, 0, ',', '.') }} VND
                                </td>
                            </tr>
                        @endforeach
                        {{-- Hàng tổng --}}
                        <tr class="table-secondary fw-bold">
                            <td>Tổng</td>
                            <td class="text-end">
                                {{ number_format((float) $revenueByDate->sum('total_revenue'), 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Doanh thu theo tháng --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white fw-bold">
                Doanh thu theo tháng 
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($revenueByMonth as $revenue)
                            <tr>
                                <td>{{ str_pad($revenue->month, 2, '0', STR_PAD_LEFT) }}/{{ $revenue->year }}</td>
                                <td class="fw-semibold text-end">
                                    {{ number_format((float) $revenue->total_revenue, 0, ',', '.') }} VND
                                </td>
                            </tr>
                        @endforeach
                        {{-- Hàng tổng --}}
                        <tr class="table-secondary fw-bold">
                            <td>Tổng</td>
                            <td class="text-end">
                                {{ number_format((float) $revenueByMonth->sum('total_revenue'), 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Doanh thu theo năm --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white fw-bold">
                Doanh thu theo năm
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Năm</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($revenueByYear as $revenue)
                            <tr>
                                <td>{{ $revenue->year }}</td>
                                <td class="fw-semibold text-end">
                                    {{ number_format((float) $revenue->total_revenue, 0, ',', '.') }} VND
                                </td>
                            </tr>
                        @endforeach
                        {{-- Hàng tổng --}}
                        <tr class="table-secondary fw-bold">
                            <td>Tổng</td>
                            <td class="text-end">
                                {{ number_format((float) $revenueByYear->sum('total_revenue'), 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


</div>
@endsection
