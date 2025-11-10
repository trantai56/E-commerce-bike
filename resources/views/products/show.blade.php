@extends('layouts.app')

@section('content')
<div class="container my-4">
    {{-- Thông tin sản phẩm --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="row g-0">
            {{-- Ảnh sản phẩm --}}
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="img-fluid rounded shadow-sm" 
                         alt="{{ $product->name }}" 
                         style="max-height: 360px; object-fit: contain;">
                @else
                    <span class="text-muted">Không có hình ảnh</span>
                @endif
            </div>

            {{-- Chi tiết sản phẩm --}}
            <div class="col-md-7">
                <div class="card-body p-4">
                    <h2 class="fw-bold text-dark mb-3">{{ $product->name }}</h2>

                    <p class="mb-2"><span class="fw-semibold">Mô tả:</span> 
                        <span class="text-muted">{{ $product->description ?? 'Không có' }}</span>
                    </p>

                    <p class="mb-2"><span class="fw-semibold">Số lượng:</span> 
                        <span class="text-muted">{{ $product->quantity }}</span>
                    </p>

                    <p class="mb-2"><span class="fw-semibold">Giá:</span> 
                        <span class="text-danger fs-3 fw-bold">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                    </p>

                    <p class="mb-2"><span class="fw-semibold">Đặc điểm:</span> 
                        <span class="text-muted">{{ $product->features ?? 'Không có' }}</span>
                    </p>

                    <p class="mb-0"><span class="fw-semibold">Danh mục:</span> 
                        <span class="badge bg-gradient bg-info text-dark px-3 py-2 rounded-pill">{{ $product->category->name }}</span>
                    </p>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            ← Quay lại
                        </a>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ⭐ Đánh giá sản phẩm --}}
    <div class="card shadow-lg border-0 mt-5 rounded-4">
        <div class="card-body">
            <h4 class="fw-bold text-dark mb-4">Đánh giá sản phẩm</h4>

            @if($product->reviews->count() > 0)
                @php
                    $avgRating = number_format($product->reviews->avg('rating'), 1);
                    $totalReviews = $product->reviews->count();
                    $ratingsCount = [];
                    for ($i = 1; $i <= 5; $i++) {
                        $ratingsCount[$i] = $product->reviews->where('rating', $i)->count();
                    }
                @endphp

                {{-- ⭐ Tổng quan đánh giá giống Shopee --}}
                <div class="row align-items-center mb-4">
                    {{-- ⭐ Trung bình --}}
                    <div class="col-md-3 text-center border-end">
                        <div class="display-4 fw-bold text-warning">{{ $avgRating }}</div>
                        <div class="fs-5 text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= round($avgRating) ? 'text-warning' : 'text-secondary' }}"></i>
                            @endfor
                        </div>
                        <small class="text-muted d-block mt-2">{{ $totalReviews }} lượt đánh giá</small>
                    </div>

                    {{-- ⭐ Thanh sao --}}
                    <div class="col-md-9">
                        @for($i = 5; $i >= 1; $i--)
                            @php
                                $percent = $totalReviews > 0 ? ($ratingsCount[$i] / $totalReviews) * 100 : 0;
                            @endphp
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2 text-nowrap fw-semibold">{{ $i }} <i class="fas fa-star text-warning"></i></span>
                                <div class="progress flex-grow-1 rounded-pill" style="height: 10px; overflow: hidden;">
                                    <div class="progress-bar bg-warning" role="progressbar"
                                         style="width: {{ $percent }}%"></div>
                                </div>
                                <span class="ms-2 text-muted small">({{ $ratingsCount[$i] }})</span>
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- Danh sách đánh giá --}}
                <div class="list-group">
                    @foreach($product->reviews as $review)
                        <div class="list-group-item border-0 border-bottom py-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $review->user->name }}</strong> 
                                    <div class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <small class="text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="mt-2 mb-1">{{ $review->comment }}</p>

                            {{-- ✅ Phản hồi từ admin --}}
                            @if($review->admin_reply)
                                <div class="mt-2 p-3 bg-light border-start border-4 border-primary rounded">
                                    <strong class="text-dark">Phản hồi từ Admin:</strong>
                                    <p class="mb-0 text-dark">{{ $review->admin_reply }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Chưa có đánh giá nào cho sản phẩm này.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .progress {
        background-color: #f1f1f1;
    }
    .progress-bar {
        background: linear-gradient(90deg, #FFD700, #FFC107);
    }
    .fa-star {
        font-size: 1.2rem;
    }
</style>
@endpush
