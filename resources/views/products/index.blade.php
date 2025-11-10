@extends('layouts.app')
@section('title', 'Sản phẩm')

@push('styles')
<style>
    /* --- GRID SẢN PHẨM (Guest/User) --- */
    body {
    background: 
        url("{{ asset('storage/products/back3.jpg') }}") no-repeat center center fixed,
        linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
    background-size: cover;
}

    .shop-grid { margin-top: .5rem; }
    .card-product {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 18px;
        box-shadow: 0 4px 10px rgba(0,0,0,.06);
        transition: all .25s ease;
        height: 100%;
        display: flex; flex-direction: column;
    }
    .card-product:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 24px rgba(0,0,0,.15);
    }
    .cp-img-wrap {
        background: #f9fbff;
        padding: 14px;
        display: flex; align-items: center; justify-content: center;
        min-height: 190px;
        border-bottom: 1px solid #eef2f7;
    }
    .cp-img { max-height: 160px; width: auto; border-radius: 12px; }
    .cp-body { padding: 16px 18px; flex: 1; }
    .cp-title { font-weight: 700; color: #0b2f55; font-size: 1.05rem; margin-bottom: 6px; }
    .cp-cat { color: #6c7a91; font-size: .9rem; margin-bottom: 4px; }
    .cp-price { color: #007bff; font-weight: 800; font-size: 1.05rem; }
    .cp-actions { padding: 0 16px 18px; display: flex; gap: .5rem; }

    .btn-cart {
        background: #007bff;
        border: none; color: #fff; font-weight: 700;
        border-radius: 10px;
        transition: filter .2s;
    }
    .btn-cart:hover { filter: brightness(.92); }
    .btn-outline-info { border-radius: 10px; font-weight: 600; }

    /* --- ADMIN TABLE --- */
    .tv-card {
        background: #fff;
        border: 1px solid #e3e8f0;
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(0,0,0,.08);
        padding: 24px;
    }
    .tv-title { color: #0b2f55 !important; font-weight: 800; }
    .btn-add {
        background: linear-gradient(90deg,#4facfe,#00f2fe);
        color: #fff; font-weight: 600; border: none; border-radius: 12px;
        padding: 9px 16px; box-shadow: 0 6px 18px rgba(0,123,255,.25);
    }
    .btn-add:hover { filter: brightness(.95); }
    .tv-table thead th {
        background: #007bff; color: #fff;
        border: 0; font-weight: 600; text-transform: uppercase;
    }
    .tv-table tbody td {
        background: #fdfdff; color: #333;
        vertical-align: middle!important;
        border-color: #eef2f8;
    }
    .img-thumb { width: 100px; height: 70px; object-fit: cover; border-radius: 10px; border: 1px solid #e0e6ef; }
    .btn-pill { border-radius: 999px; padding: .35rem .75rem; font-size: .85rem; font-weight: 600; }
    .btn-view { background:#17a2b8; border:none; color:#fff }
    .btn-edit { background:#007bff; border:none; color:#fff }
    .btn-del  { background:#dc3545; border:none; color:#fff }
    .btn-success { border-radius: 999px; font-weight: 600; }
    .price { font-weight: 700; color:#007bff }
</style>
@endpush

@section('content')

{{-- FLASH --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- GUEST / USER --}}
@guest
    <h2 class="mb-3 fw-bold text-primary">Sản phẩm</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 shop-grid">
        @forelse($products as $p)
            <div class="col">
                <div class="card-product">
                    <div class="cp-img-wrap">
                        @php
                            $img = $p->image ? asset('storage/'.$p->image) : 'https://via.placeholder.com/420x260?text=No+Image';
                        @endphp
                        <img class="cp-img" src="{{ $img }}" alt="{{ $p->name }}">
                    </div>
                    <div class="cp-body">
                        <div class="cp-title">{{ $p->name }}</div>
                        <div class="cp-cat">{{ $p->category->name ?? 'Chưa phân loại' }}</div>
                        <div class="cp-price">{{ number_format($p->price,0,',','.') }} VND</div>
                    </div>
                    <div class="cp-actions">
                        <a href="{{ route('products.show', $p->id) }}" class="btn btn-outline-info w-50">Xem</a>
                        <form action="{{ route('cart.add', $p->id) }}" method="POST" class="w-50">
                            @csrf
                            <button class="btn btn-cart w-100"> Giỏ</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col"><div class="alert alert-info">Chưa có sản phẩm.</div></div>
        @endforelse
    </div>

@else
    @if(auth()->user()->role !== 'admin')
        {{-- USER --}}
        <h2 class="mb-3 fw-bold text-dark">Sản phẩm</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 shop-grid">
            @foreach($products as $p)
                <div class="col">
                    <div class="card-product">
                        <div class="cp-img-wrap">
                            @php $img = $p->image ? asset('storage/'.$p->image) : 'https://via.placeholder.com/420x260?text=No+Image'; @endphp
                            <img class="cp-img" src="{{ $img }}" alt="{{ $p->name }}">
                        </div>
                        <div class="cp-body">
                            <div class="cp-title">{{ $p->name }}</div>
                            <div class="cp-cat">{{ $p->category->name ?? 'Chưa phân loại' }}</div>
                            <div class="cp-price">{{ number_format($p->price,0,',','.') }} VND</div>
                        </div>
                        <div class="cp-actions">
                            <a href="{{ route('products.show', $p->id) }}" class="btn btn-outline-info w-50">Xem</a>
                            <form action="{{ route('cart.add', $p->id) }}" method="POST" class="w-50">
                                @csrf
                                <button class="btn btn-cart w-100">Giỏ</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else
        {{-- ADMIN --}}
        <div class="tv-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="tv-title mb-0">Quản lý sản phẩm</h2>
                <a class="btn btn-add" href="{{ route('products.create') }}">Thêm sản phẩm</a>
            </div>

            <div class="table-responsive">
                <table class="table tv-table table-hover align-middle text-center mb-3">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên</th>
                            <th>Mô tả</th>
                            <th>SL</th>
                            <th>Giá</th>
                            <th>Đặc điểm</th>
                            <th>Danh mục</th>
                            <th>Ảnh</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $item)
                        <tr>
                            <td><span class="badge bg-primary">{{ $item->id }}</span></td>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td class="text-start">{{ $item->description }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="price">{{ number_format($item->price, 0, ',', '.') }} VND</td>
                            <td class="text-start">{{ $item->features }}</td>
                            <td class="fw-semibold">{{ $item->category->name ?? '' }}</td>
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/'.$item->image) }}" class="img-thumb" alt="Hình ảnh">
                                @else
                                    <span class="text-muted">Không có</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-view btn-sm btn-pill me-1" href="{{ route('products.show', $item->id) }}">Xem</a>
                                <!-- <form action="{{ route('cart.add', $item->id) }}" method="POST" class="d-inline me-1">
                                    @csrf
                                    <button class="btn btn-success btn-sm btn-pill">Giỏ</button>
                                </form> -->
                                <a class="btn btn-edit btn-sm btn-pill me-1" href="{{ route('products.edit', $item->id) }}">Sửa</a>
                                <form action="{{ route('products.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-del btn-sm btn-pill" onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endguest
@endsection
