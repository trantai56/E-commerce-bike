@extends('layouts.app')
@section('title','Phân tích hành vi & Marketing')

@section('content')
<div class="container py-5">

    <!-- Header -->
    <div class="mb-5 text-center">
        <h2 class="fw-bold text-primary mb-2">Bảng điều khiển Marketing</h2>
        <p class="text-muted">Theo dõi hành vi người dùng và gợi ý chiến lược tăng trưởng</p>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <!-- Tổng số hành vi -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="bg-overlay" 
                     style="background-image: url('https://images.pexels.com/photos/276517/pexels-photo-276517.jpeg');">
                </div>
                <div class="card-body text-center py-5 position-relative text-white">
                    <h5 class="fw-bold mb-2">Tổng số hành vi</h5>
                    <p class="display-6 fw-bold">{{ $totalActions ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Sản phẩm hot -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden stat-card">
                <div class="bg-overlay" 
                     style="background-image: url('https://images.pexels.com/photos/100582/pexels-photo-100582.jpeg');">
                </div>
                <div class="card-body text-center py-5 position-relative text-white">
                    <h5 class="fw-bold mb-2">Sản phẩm hot</h5>
                    @if(isset($topViewed) && $topViewed->count() > 0)
                        <p class="fs-5 fw-bold">{{ $topViewed->first()->product_name }}</p>
                        <span class="badge bg-light text-dark px-3 py-2">
                            {{ $topViewed->first()->views }} lượt xem
                        </span>
                    @else
                        <p class="fs-5">Chưa có dữ liệu</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="row g-4">
        <!-- Top sản phẩm -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-primary text-white fw-bold">Top 5 sản phẩm được xem nhiều</div>
                <ul class="list-group list-group-flush">
                    @forelse($topViewed as $p)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $p->product_name }}</strong>
                                <small class="text-muted d-block">ID: {{ $p->product_id }}</small>
                            </div>
                            <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $p->views }} lượt xem</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">Chưa có dữ liệu sản phẩm.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Top user -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-primary text-white fw-bold">Top 5 người dùng hoạt động nhiều</div>
                <ul class="list-group list-group-flush">
                    @php $topUsersSafe = $topUsers ?? collect(); @endphp
                    @forelse($topUsersSafe as $u)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ optional($u->user)->name ?? 'User#' . $u->user_id }}</strong>
                            </div>
                            <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $u->actions }} hành động</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">Chưa có dữ liệu user</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Marketing Strategies -->
    <div class="mt-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-primary text-white fw-bold">✨ Gợi ý chiến lược Marketing</div>
            <div class="card-body row g-4">
                @forelse($strategies as $s)
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-3 hover-shadow transition" style="background-color: #f9fbff;">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary mb-2">{{ $s['title'] }}</h6>
                                <p class="text-dark mb-2">{{ $s['description'] }}</p>
                                <p class="mb-0">
                                    <span class="fw-semibold text-primary">Khuyến nghị:</span> {{ $s['recommendation'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Chưa có chiến lược nào.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        position: relative;
        color: #fff;
    }
    .stat-card .bg-overlay {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        filter: brightness(0.4); /* làm mờ tối nền */
    }
    .stat-card .card-body {
        position: relative;
        z-index: 2;
    }
    .hover-shadow:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
