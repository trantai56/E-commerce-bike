@extends('layouts.app')
@section('title','Thanh toán')

@section('content')
<h2 class="fw-bold text-dark mb-4">Thanh toán</h2>

<div class="row g-4">
    <!-- FORM -->
    <div class="col-lg-7">
        <form action="{{ route('checkout.store') }}" method="POST" class="card shadow-sm border-0 rounded-4">
            @csrf
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-3">Thông tin giao hàng</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Họ tên người nhận</label>
                    <input name="shipping_name" 
                           class="form-control rounded-3" 
                           value="{{ old('shipping_name', auth()->user()->name) }}" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Số điện thoại</label>
                    <input name="shipping_phone" 
                           class="form-control rounded-3" 
                           value="{{ old('shipping_phone', auth()->user()->phone ?? '') }}" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Địa chỉ giao hàng</label>
                    <input name="shipping_address" 
                           class="form-control rounded-3" 
                           value="{{ old('shipping_address', auth()->user()->address ?? '') }}" 
                           required>
                </div>

                <h5 class="fw-bold text-primary mt-4 mb-3">Thanh toán</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Phương thức</label>
                    <select name="payment_method" class="form-select rounded-3">
                        <option value="cod" {{ old('payment_method')=='cod' ? 'selected' : '' }}>COD - Thanh toán khi nhận hàng</option>
                        <option value="momo" {{ old('payment_method')=='momo' ? 'selected' : '' }}>MoMo (thử nghiệm)</option>
                    </select>
                </div>

                <!-- Ghi chú -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ghi chú</label>
                    <textarea name="note" rows="3" class="form-control rounded-3">{{ old('note') }}</textarea>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-primary btn-lg px-4 rounded-3 shadow-sm">Đặt hàng</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-3">Quay lại giỏ</a>
                </div>
            </div>
        </form>
    </div>

    <!-- SUMMARY -->
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-3">🛒 Tóm tắt đơn hàng</h5>

                <ul class="list-group list-group-flush">
                    @foreach($items as $it)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">{{ $it->product->name ?? 'Sản phẩm' }}</div>
                                <small class="text-muted">x{{ $it->quantity }} • {{ number_format($it->price,0,',','.') }} đ</small>
                            </div>
                            <div class="fw-bold">{{ number_format($it->quantity * $it->price,0,',','.') }} đ</div>
                        </li>
                    @endforeach

                    <!-- Tạm tính -->
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="fw-semibold">Tạm tính</span>
                        <span>{{ number_format($total,0,',','.') }} đ</span>
                    </li>

                    <!-- Giảm giá -->
                    @if(session('discount') && session('discount') > 0)
                        <li class="list-group-item d-flex justify-content-between text-danger">
                            <span class="fw-semibold">Giảm giá ({{ session('coupon_code') }})</span>
                            <span>-{{ number_format(session('discount'),0,',','.') }} đ</span>
                        </li>
                    @endif

                    <!-- Tổng thanh toán -->
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="fw-bold fs-5">Tổng thanh toán</span>
                        <span class="fw-bold text-success fs-5">
                            {{ number_format($total - session('discount',0),0,',','.') }} đ
                        </span>
                    </li>
                </ul>

                <!-- Form nhập mã giảm giá riêng -->
                <form action="{{ route('checkout.create') }}" method="GET" class="mt-3 d-flex">
                    <input type="text" name="coupon_code" 
                           class="form-control rounded-start-3"
                           placeholder="Nhập mã giảm giá..."
                           value="{{ request('coupon_code', session('coupon_code')) }}">
                    <button type="submit" class="btn btn-outline-primary rounded-end-3">Áp dụng</button>
                </form>
                @if(session('error'))
                    <small class="text-danger">{{ session('error') }}</small>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
