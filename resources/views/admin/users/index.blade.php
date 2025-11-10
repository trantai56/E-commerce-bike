@extends('layouts.app')
@section('title','Quản lý người dùng')

@section('content')
<style>
    body {
        background: 
            url("{{ asset('storage/products/back4.jpg') }}") no-repeat center center fixed,
            linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
        background-size: cover;
    }
    </style>
<div class="container">
    <h2 class="fw-bold text-primary mb-4">Quản lý người dùng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<div class="mb-3 text-end">
    <a href="{{ route('admin.users.create') }}" class="btn btn-success bg-primary text-white">
         Thêm người dùng
    </a>
</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge bg-light text-primary border">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show',$u->id) }}" class="btn btn-outline-info btn-sm">Xem</a>
                        <a href="{{ route('admin.users.edit',$u->id) }}" class="btn btn-outline-primary btn-sm">Sửa</a>
                        <form action="{{ route('admin.users.destroy',$u->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa user này?')">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
