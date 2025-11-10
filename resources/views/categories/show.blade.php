@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Chi tiết danh mục</h4>
            <a class="btn btn-light btn-sm" href="{{ route('categories.index') }}">
                ← Quay lại
            </a>
        </div>
        <div class="card-body text-center p-4">
            <h5 class="fw-bold text-dark">Tên danh mục</h5>
            <p class="fs-5 text-muted mb-0">{{ $category->name }}</p>
        </div>
    </div>
</div>
@endsection
