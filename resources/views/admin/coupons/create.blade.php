@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thêm mã giảm giá</h2>
    <form action="{{ route('admin.coupons.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Mã</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Loại</label>
            <select name="type" class="form-select">
                <option value="percent">Phần trăm</option>
                <option value="fixed">Số tiền</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Giá trị</label>
            <input type="number" step="0.01" name="discount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Bắt đầu</label>
            <input type="datetime-local" name="start_date" class="form-control">
        </div>
        <div class="mb-3">
            <label>Kết thúc</label>
            <input type="datetime-local" name="end_date" class="form-control">
        </div>
        <button class="btn btn-success">Lưu</button>
    </form>
</div>
@endsection
