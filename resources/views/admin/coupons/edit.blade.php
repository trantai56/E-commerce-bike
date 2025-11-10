@extends('layouts.app')
@section('title','Sửa mã giảm giá')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Sửa mã giảm giá</h2>

    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST" class="card shadow-sm p-4 rounded-4">
        @csrf
        @method('PUT')

        <!-- Mã -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Mã giảm giá</label>
            <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="form-control rounded-3" required>
        </div>

        <!-- Loại -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Loại</label>
            <select name="type" class="form-select rounded-3" required>
                <option value="percent" {{ $coupon->type === 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }}>Số tiền cố định</option>
            </select>
        </div>

        <!-- Giá trị -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Giá trị giảm</label>
            <input type="number" name="discount" value="{{ old('discount', $coupon->discount) }}" class="form-control rounded-3" required>
        </div>

        <!-- Số lượng -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Số lượng còn</label>
            <input type="number" name="quantity" value="{{ old('quantity', $coupon->quantity) }}" class="form-control rounded-3" required>
        </div>

        <!-- Đối tượng -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Đối tượng áp dụng</label>
            <input type="text" name="target" value="{{ old('target', $coupon->target) }}" class="form-control rounded-3">
            <small class="text-muted">VD: tất cả / khách VIP / sản phẩm X</small>
        </div>

        <!-- Ngày bắt đầu -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Ngày bắt đầu</label>
            <input type="date" name="start_date" value="{{ old('start_date', $coupon->start_date ? \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d') : '') }}" class="form-control rounded-3">
        </div>

        <!-- Ngày kết thúc -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Ngày kết thúc</label>
            <input type="date" name="end_date" value="{{ old('end_date', $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('Y-m-d') : '') }}" class="form-control rounded-3">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary px-4">⬅ Quay lại</a>
        </div>
    </form>
</div>
@endsection
