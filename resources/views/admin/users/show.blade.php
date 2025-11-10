@extends('layouts.app')
@section('title','Chi tiết người dùng #'.$user->id)

@section('content')
<div class="container">
    <h2 class="fw-bold text-primary mb-4">Chi tiết người dùng</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Tên:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p>
                <strong>Vai trò:</strong>
                <span class="badge bg-light text-primary border">
                    {{ ucfirst($user->role) }}
                </span>
            </p>
            <p><strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Quay lại</a>
        <a href="{{ route('admin.users.edit',$user->id) }}" class="btn btn-primary">Sửa</a>
    </div>
</div>
@endsection
