@extends('layouts.app')
@section('title','Tin tức & Voucher')

@section('content')
<div class="container my-5">

    <!-- HEADING -->
    <div class="text-center mb-5">
        <h2 class="fw-bold display-6 text-gradient">Tin tức & Ưu đãi</h2>
        <p class="text-muted">Cập nhật khuyến mãi và tin tức mới nhất dành cho bạn</p>
    </div>

    <!-- SLIDER -->
    <div id="newsCarousel" class="carousel slide mb-5 shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner">
            @foreach($banners as $i => $banner)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <img src="{{ $banner }}" class="d-block w-100" 
                         style="max-height:420px; object-fit:cover;" alt="Banner {{ $i+1 }}">
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
    <span>&lt;</span>
</button>
<button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
    <span>&gt;</span>
</button>

    </div>

    <!-- VOUCHERS -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">Voucher khuyến mãi</h3>
        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
            {{ count($coupons) }} voucher khả dụng
        </span>
    </div>

    <div class="row g-4">
    @php
        $backgrounds = [
            asset('storage/products/vou1.jpg'),
            asset('storage/products/vou2.jpg'),
            asset('storage/products/vou3.jpg'),
            asset('storage/products/vou2.jpg'),
            asset('storage/products/vou1.jpg'),
        ];
    @endphp

    @foreach($coupons as $i => $coupon)
        <div class="col-md-4">
            <div class="voucher-card shadow-lg"
                 style="background: url('{{ $backgrounds[$i % count($backgrounds)] }}') center/cover no-repeat;">
                <div class="overlay"></div>
                <div class="voucher-header">
                    <span class="fw-bold">{{ $coupon->code }}</span>
                    <span class="badge bg-danger">Hot</span>
                </div>
                <div class="voucher-body">
                    <p class="discount">
                        @if($coupon->type === 'percent')
                            -{{ $coupon->discount }}%
                        @else
                            -{{ number_format($coupon->discount,0,',','.') }}đ
                        @endif
                    </p>
                    <p class="expiry">
                        HSD: {{ $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('d/m/Y') : 'Không giới hạn' }}
                    </p>
                    <button class="btn btn-added rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1 mx-auto" disabled>
    Đã lưu
</button>

                </div>
            </div>
        </div>
    @endforeach
</div>


</div>
@endsection

@push('styles')
<style>
.text-gradient {
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.hover-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.custom-carousel-btn {
    position: absolute;
    top: 50%; /* căn giữa chiều cao */
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: rgba(255,255,255,0.85);
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: bold;
    color: gray;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    z-index: 5;
}

.custom-carousel-btn span {
    line-height: 1;
    top : 50%;
    transform: translateY(-10%);
}

.custom-carousel-btn:hover {
    background: #bab9b9ff;
    color: #fff;
    transform: translateY(-50%) scale(1.15);
}

/* giữ nút trái/phải ra ngoài một chút */
.carousel-control-prev.custom-carousel-btn {
    left: 15px;
}
.carousel-control-next.custom-carousel-btn {
    right: 15px;
}


.voucher-card {
    position: relative;
    border-radius: 20px;
    padding: 20px;
    height: 220px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    color: #fff; /* chữ trắng */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.voucher-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 24px rgba(0,0,0,0.25);
}
.voucher-card .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55); /* ảnh mờ đi */
    border-radius: 20px;
}
.voucher-header,
.voucher-body {
    position: relative;
    z-index: 2;
}
.voucher-header {
    display: flex;
    justify-content: space-between;
    font-size: 1.1rem;
}
.voucher-body .discount {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 5px;
    color: #fff;
}
.voucher-body .expiry {
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
@endpush
