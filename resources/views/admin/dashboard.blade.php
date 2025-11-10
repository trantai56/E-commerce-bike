@extends('layouts.app')

@section('title', 'Trang quản trị')

@push('styles')
<style>
    body {
         background: 
        url("{{ asset('storage/products/back1.jpg') }}") no-repeat center center fixed,
        linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
    background-size: cover;
    }

    /* --- DASHBOARD --- */
    .admin-dashboard {
        max-width: 1100px;
        margin: 60px auto;
        padding: 30px;
        /* background: rgba(255, 255, 255, 0.9); */
        border-radius: 22px;
        /* box-shadow: 0 10px 30px rgba(0,0,0,.08); */
        /* backdrop-filter: blur(10px); */
    }
    .admin-welcome {
        font-weight: 800;
        color: #0b2f55 !important;
        margin-bottom: 2rem;
        text-align: center;
    }
    .admin-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.8rem;
    }
    .admin-card {
        background: linear-gradient(135deg, #f0f8ff, #e6f2ff);
        border: 1px solid #cfdff6;
        border-radius: 18px;
        box-shadow: 0 4px 12px rgba(0,0,0,.05);
        padding: 28px 24px;
        text-align: center;
        transition: transform .25s ease, box-shadow .25s ease;
        text-decoration: none !important;
    }
    .admin-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,.12);
        background: linear-gradient(135deg, #e0f0ff, #d6ecff);
    }
    .admin-card h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0b2f55;
        margin-bottom: 8px;
    }
    .admin-card p {
        font-size: .95rem;
        color: #3c4f68;
        margin: 0;
    }
    .logout-form {
        margin-top: 2.5rem;
        text-align: center;
    }
    .btn-logout {
        background: linear-gradient(90deg,#42a5f5,#1e88e5);
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 14px;
        padding: 12px 32px;
        font-size: 1rem;
        box-shadow: 0 6px 16px rgba(66,165,245,.35);
        transition: .2s;
    }
    .btn-logout:hover {
        filter: brightness(.95);
    }
</style>
@endpush

@section('content')
<div class="admin-dashboard">
    <h1 class="admin-welcome">Xin chào Admin!</h1>

    <div class="admin-cards">
        <a href="{{ route('products.index') }}" class="admin-card">
            <h2>Quản lý Sản phẩm</h2>
            <p>Xem, thêm, sửa, xóa sản phẩm</p>
        </a>

        <a href="{{ route('categories.index') }}" class="admin-card">
            <h2>Quản lý Danh mục</h2>
            <p>Xem và chỉnh sửa danh mục</p>
        </a>

        <a href="{{ route('orders.index') }}" class="admin-card">
            <h2>Quản lý Đơn hàng</h2>
            <p>Theo dõi và xử lý đơn hàng</p>
        </a>
    </div>

    <!-- <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="btn btn-logout">Đăng xuất</button>
    </form> -->
</div>
@endsection
