@extends('layouts.app')
@section('title','Quản lý đơn hàng')

@section('content')
<style>
    body {
        background: 
            url("{{ asset('storage/products/back5.jpg') }}") no-repeat center center fixed,
            linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
        background-size: cover;
    }
    .order-table {
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .order-table thead {
        background: #0d6efd; /* xanh dương Bootstrap */
        color: #fff;
    }
    .order-table th, 
    .order-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }
    .order-table tbody tr {
        border-bottom: 1px solid #dee2e6;
        transition: background 0.2s;
    }
    .order-table tbody tr:hover {
        background: #f0f8ff; /* xanh nhạt */
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-paid { background: #d1e7dd; color: #0f5132; }
    .status-pending { background: #fff3cd; color: #664d03; }
    .status-cancel { background: #f8d7da; color: #842029; }
</style>

<div class="container">
    <h2 class="fw-bold text-primary mb-4">Quản lý đơn hàng</h2>

    @if($orders->isEmpty())
        <div class="alert alert-info shadow-sm">Chưa có đơn hàng nào.</div>
    @else
        <div class="table-responsive">
            <table class="table order-table text-center align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($orders as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->id }}</td>
                        <td>{{ $o->user->name ?? 'N/A' }}</td>
                        <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold text-primary">
                            {{ number_format($o->total_amount,0,',','.') }} đ
                        </td>
                        <td class="text-uppercase">{{ $o->payment_method }}</td>
                        <td>
                            @if($o->status === 'paid')
                                <span class="status-badge status-paid">Đã thanh toán</span>
                            @elseif($o->status === 'pending')
                                <span class="status-badge status-pending">Chờ xử lý</span>
                            @else
                                <span class="status-badge status-cancel">{{ ucfirst($o->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show',$o->id) }}" 
                               class="btn btn-outline-primary btn-sm">
                                Xem
                            </a>
                            <form action="{{ route('admin.orders.destroy',$o->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" 
                                        onclick="return confirm('Xóa đơn hàng này?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Phân trang --}}
        <div class="mt-3">
       {{ $orders->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
