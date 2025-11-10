@extends('layouts.app')
@section('title','Chi tiết đơn')

@push('styles')
<style>
    /* --- CARD --- */
    .order-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 14px rgba(0,0,0,.08);
        padding: 22px 24px;
        margin-bottom: 20px;
        border: 1px solid #e3e8f0;
    }
    .order-title {
        font-weight: 700;
        color: #0b2f55;
        margin-bottom: 16px;
        font-size: 1.2rem;
    }
    .order-info div {
        margin-bottom: 10px;
        font-size: 20px;
        color: #333;
    }

    /* --- STATUS BADGE --- */
    .order-status {
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: .9rem;
        display: inline-block;
    }
    .order-status.paid { background: #d1f7d6; color: #1d7a32; }
    .order-status.pending { background: #fff3cd; color: #856404; }
    .order-status.failed { background: #f8d7da; color: #721c24; }

    /* --- PRODUCT LIST --- */
    .list-group-item {
        border: none;
        padding: 10px 0;
        font-size: 15px;
        color: #444;
    }
    .list-group-item + .list-group-item { border-top: 1px solid #eef2f7; }
    .order-total {
        font-size: 1.1rem;
        font-weight: 800;
        color: #007bff;
    }
</style>
@endpush

@section('content')
<div class="container my-4">
    <h2 class="fw-bold text-primary mb-4">Đơn hàng #{{ $order->id }}</h2>

    <div class="row g-4">
        <!-- Thông tin giao hàng -->
        <div class="col-lg-6">
            <div class="order-card">
                <h5 class="order-title">Thông tin giao hàng</h5>
                <div class="order-info">
                    <div>Người dùng: <strong>{{ $order->shipping_name }}</strong></div>
                    <div>Điện thoại: <strong>{{ $order->shipping_phone }}</strong></div>
                    <div>Địa chỉ: <strong>{{ $order->shipping_address }}</strong></div>
                    <div>Thanh toán: <strong>{{ strtoupper($order->payment_method) }}</strong></div>
                    <div>
                        🧾 Trạng thái: 
                        <span class="order-status 
                            {{ $order->status === 'paid' ? 'paid' : ($order->status === 'pending' ? 'pending' : 'failed') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    @if($order->note)
                        <div class="mt-2"><em>Ghi chú: {{ $order->note }}</em></div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="col-lg-6">
            <div class="order-card">
                <h5 class="order-title">Sản phẩm</h5>
                <ul class="list-group">
                    @foreach($order->items as $it)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $it->product->name ?? ('SP#'.$it->product_id) }} × {{ $it->quantity }}</span>
                            <span>{{ number_format($it->price * $it->quantity,0,',','.') }} đ</span>
                        </li>
                    @endforeach
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Tổng cộng</strong>
                        <span class="order-total">{{ number_format($order->total_amount,0,',','.') }} đ</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Nút hành động -->
<div class="mt-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary me-2">
        ⬅ Quay lại
    </a>

    @if($order->status === 'pending')
        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                Hủy đơn
            </button>
        </form>
    @endif
</div>



@endsection
