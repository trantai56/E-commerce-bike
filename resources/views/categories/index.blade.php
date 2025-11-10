@extends('layouts.app')

@section('title', 'Category Bike')

@push('styles')
<style>
    body {
        background: 
            url("{{ asset('storage/products/back2.webp') }}") no-repeat center center fixed,
            linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
        background-size: cover;
    }

    .tv-card {
        /* background: linear-gradient(180deg, #a7caeeff 0%, #8ab6f1ff 100%); */
       background: white;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 18px;
        padding: 26px 26px 8px;
        box-shadow: 0 10px 24px rgba(0,0,0,0.25);
    }
    .tv-title {
        color: #fff;
        font-weight: 800;
        letter-spacing: .3px;
    }
    .btn-add {
        background: linear-gradient(90deg, #4facfe, #00f2fe);
        color: #162c4aff;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        padding: 9px 14px;
        box-shadow: 0 6px 18px rgba(255, 193, 7, .25);
    }
    .btn-add:hover { filter: brightness(0.95); }

    .tv-table thead th {
        background: #0548a7ff;
        color: #e9f0ff;
        border: 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .tv-table tbody td {
        background: rgba(255,255,255,0.02);
        vertical-align: middle !important;
        border-color: rgba(255,255,255,0.06);
    }
    .tv-badge {
        padding: 6px 10px; border-radius: 999px;
        font-weight: 700; font-size: .85rem;
    }

    /* --- ACTION BUTTONS --- */
    .btn-pill { border-radius: 999px; padding: .35rem .75rem; font-weight: 600; border: none; }
    .btn-view { background: linear-gradient(90deg,#42e695,#3bb2b8); color:#fff; }
    .btn-edit { background: linear-gradient(90deg,#4facfe,#00f2fe); color:#fff; }
    .btn-del  { background: linear-gradient(90deg,#ff6a88,#ff99ac); color:#fff; }
    .btn-view:hover, .btn-edit:hover, .btn-del:hover { filter: brightness(.92); }

    /* --- IMAGE THUMB --- */
    .img-thumb {
        width: 80px; height: 60px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .empty-state {
        padding: 22px; border-radius: 12px; text-align: center;
        background: rgba(255,255,255,0.04); color: #cfe0ff;
    }
</style>
@endpush

@section('content')
<div class="container my-4">
    <div class="tv-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="tv-title mb-0">Danh mục</h2>

            {{-- ✅ Chỉ admin mới được tạo Category --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="btn btn-add" href="{{ route('categories.create') }}">Thêm Category</a>
                @endif
            @endauth
        </div>

        {{-- Thông báo --}}
        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @endif

        @if($categories->count() === 0)
            <div class="empty-state mt-2">
                Chưa có danh mục nào.  
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('categories.create') }}" class="text-warning fw-bold">Tạo danh mục đầu tiên</a>
                    @endif
                @endauth
            </div>
        @else
            <div class="table-responsive">
                <table class="table tv-table table-hover align-middle text-center mb-3">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th class="text-start">Tên danh mục</th>
                       
                            <th width="260">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                        <tr>
                            <td>
                                <span class="badge bg-primary tv-badge">{{ $category->id }}</span>
                            </td>
                            <td class="text-start fw-semibold">{{ $category->name }}</td>
                            
                            <td>
                                <a class="btn btn-view btn-sm btn-pill me-1" href="{{ route('categories.show', $category->id) }}">Xem</a>
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <a class="btn btn-edit btn-sm btn-pill me-1" href="{{ route('categories.edit', $category->id) }}">Sửa</a>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-del btn-sm btn-pill"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
