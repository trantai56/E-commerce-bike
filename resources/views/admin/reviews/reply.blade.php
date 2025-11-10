@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Trả lời đánh giá của {{ $review->user->name }}</h2>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Sản phẩm:</strong> {{ $review->product->name }}</p>
            <p><strong>Số sao:</strong> {{ str_repeat('⭐', $review->rating) }}</p>
            <p><strong>Nhận xét:</strong> {{ $review->comment }}</p>
        </div>
    </div>

    <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Trả lời</label>
            <textarea name="admin_reply" rows="4" class="form-control">{{ old('admin_reply', $review->admin_reply) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Gửi trả lời</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
