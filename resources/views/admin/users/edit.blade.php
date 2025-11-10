@extends('layouts.app')
@section('title','Chỉnh sửa người dùng')

@section('content')
<div class="container">
    <h2 class="fw-bold text-dark mb-3">Chỉnh sửa người dùng</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" value="{{ old('name',$user->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select" required>
                <option value="admin" @selected($user->role==='admin')>Admin</option>
                <option value="customer" @selected($user->role==='customer')>Customer</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection
