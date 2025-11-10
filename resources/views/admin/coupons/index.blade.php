@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Danh sách mã giảm giá</h2>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary mb-2">+ Thêm mã</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Loại</th>
                <th>Giá trị</th>
                <th>Số lượng</th>
                <th>Bắt đầu</th>
                <th>Kết thúc</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($coupons as $coupon)
            <tr>
                <td>{{ $coupon->code }}</td>
                <td>{{ $coupon->type }}</td>
                <td>{{ $coupon->discount }}</td>
                <td>{{ $coupon->quantity }}</td>
                <td>{{ $coupon->start_date }}</td>
                <td>{{ $coupon->end_date }}</td>
                <td>
                    <a href="{{ route('admin.coupons.edit',$coupon) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('admin.coupons.destroy',$coupon) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa?')">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $coupons->links() }}
</div>
@endsection
