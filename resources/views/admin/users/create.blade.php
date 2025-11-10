@extends('layouts.app')

@section('title','Thêm người dùng')

@section('content')
<div class="container">
    <h2 class="fw-bold text-primary mb-4">➕ Thêm người dùng</h2>

    <div class="card shadow rounded-3 border-0">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST" class="row g-3">
                @csrf

                {{-- Tên --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tên <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Nhập tên người dùng" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email (tùy chọn) --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email (tùy chọn)</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Ví dụ: user@gmail.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mật khẩu --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Ít nhất 6 ký tự" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nhập lại mật khẩu --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control" 
                           placeholder="Nhập lại mật khẩu" required>
                </div>

                {{-- Vai trò --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vai trò <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Người dùng</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Quản trị</option>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">⬅ Quay lại</a>
                    <button type="submit" class="btn btn-success">💾 Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
