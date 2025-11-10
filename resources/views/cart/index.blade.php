@extends('layouts.app')

@section('title', 'Giỏ hàng')

@push('styles')
<style>
    body {
        background: 
            url("{{ asset('storage/products/back4.jpg') }}") no-repeat center center fixed,
            linear-gradient(135deg, #a6c3f0ff 0%, #88b0e8ff 100%);
        background-size: cover;
    }
    .cart-title {
        font-weight: 800;
        
    }
    .cart-table thead th {
        background: #0f2c55;
        color: #e9f0ff;
        border: 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .cart-table tbody td {
        /* background: rgba(255,255,255,0.02); */
        color: #5f5f60ff;
        vertical-align: middle !important;
        /* border-color: rgba(255,255,255,0.06); */
    }
    .img-thumb {
        width: 90px; height: 60px; object-fit: cover; border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }
    .price {
        font-weight: 800;
        color: #ffd34e;
    }
    .btn-update {
        background: #1e88e5; color: #fff; font-weight: 600;
    }
    .btn-del {
        background: #e53935; color: #fff; font-weight: 600;
    }
    .btn-clear {
        background: #b71c1c; color: #fff; font-weight: 700;
    }
    .btn-gold {
    background: #1e88e5;
    color: #0f2c55;
    font-weight: 700;
    border: 2px solid #60605fff; /* ✅ thêm border */
    border-radius: 50px;        /* bo tròn nút */
    transition: all 0.3s ease;
}

.btn-gold:hover {
    background: #948eefff;
    color: #fff;
    border-color: #948eefff;      /* đổi màu border khi hover */
}
    .summary-row td {
        font-weight: 800;
        /* background: rgba(255,255,255,0.06) !important; */
        /* color: #fff !important; */
    }
</style>
@endpush

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="cart-title text-primary">Giỏ hàng</h2>
        @if(count($cart->items) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Xóa tất cả sản phẩm trong giỏ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-clear btn-sm">Xóa tất cả</button>
            </form>
        @endif
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart->items) === 0)
        <div class="p-4 text-center text-muted" style="background:rgba(255,255,255,.04);border-radius:12px;">
            Giỏ hàng của bạn đang trống.  
            <a href="{{ route('products.index') }}" class="fw-bold text-warning">Xem sản phẩm</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table cart-table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>SP</th>
                        <th>Tên</th>
                        <th>Giá</th>
                        <th>SL</th>
                        <th>Thành tiền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>

                {{-- (giữ nguyên mọi phần khác của bạn) --}}
                <tbody>
                    @foreach($cart->items as $item)
                    <tr>
                        <td>
                            @if($item->product->image)
                                <img src="{{ asset('storage/'.$item->product->image) }}" class="img-thumb" alt="">
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->product->name }}</td>
                        <td class="price">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex justify-content-center">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                    class="form-control form-control-sm w-50 me-2">
                                <button type="submit" class="btn btn-update btn-sm">Cập nhật</button>
                            </form>
                        </td>
                        <td class="price">{{ number_format($item->quantity * $item->price, 0, ',', '.') }} đ</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" 
                                  onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-del btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    <tr class="summary-row">
                        <td colspan="3" class="text-end">Tổng:</td>
                        <td>{{ $totalQty }}</td>
                        <td colspan="2">{{ number_format($totalCost, 0, ',', '.') }} đ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- ➕ THÊM MỚI: Nút Thanh toán đặt SAU bảng (đúng cấu trúc HTML) --}}
        <div class="text-end mt-3">
            <a href="{{ route('checkout.create') }}" class="btn btn-gold btn-lg">
                Thanh toán
            </a>
        </div>
        {{-- ✅ Lịch sử mua hàng gần đây (chèn ngay dưới nút thanh toán) --}}
@include('orders._mini_history', ['orders' => $recentOrders ?? collect()])
    @endif
</div>
@endsection
