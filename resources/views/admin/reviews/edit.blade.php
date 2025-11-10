@extends('layouts.app')

@section('title','Sửa đánh giá')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-3">✏️ Sửa đánh giá #{{ $review->id }}</h2>

    <form action="{{ route('admin.reviews.update',$review->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Số sao</label>
            <select name="rating" class="form-select">
                @for($i=1;$i<=5;$i++)
                    <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>
                        {{ str_repeat('⭐',$i) }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nhận xét</label>
            <textarea name="comment" class="form-control" rows="3">{{ $review->comment }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
