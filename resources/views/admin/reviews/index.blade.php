@extends('layouts.app')

@section('title','Quản lý đánh giá')

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4 text-primary">Quản lý đánh giá</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Người dùng</th>
                    <th>Sản phẩm</th>
                    <th>Đơn hàng</th>
                    <th>Đánh giá</th>
                    <th>Nhận xét</th>
                    <th>Phản hồi Admin</th>
                    <th>Ngày</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>{{ $review->user->name ?? 'N/A' }}</td>
                        <td>{{ $review->product->name ?? 'N/A' }}</td>
                        <td>#{{ $review->order->id ?? 'N/A' }}</td>
                        <td class="text-warning">
                            {{ str_repeat('⭐', $review->rating) }}
                        </td>
                        <td class="text-start">{{ $review->comment ?? '—' }}</td>
                        <td class="text-start">
                            @if($review->admin_reply)
                                <span class="badge bg-success">Đã trả lời</span>
                                <div class="small text-muted mt-1">
                                    {{ $review->admin_reply }}
                                </div>
                            @else
                                <span class="badge bg-secondary">Chưa trả lời</span>
                            @endif
                        </td>
                        <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.reviews.edit',$review->id) }}" 
                               class="btn btn-sm btn-outline-success mb-1">
                                Trả lời
                            </a>
                            <form action="{{ route('admin.reviews.destroy',$review->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Bạn có chắc muốn xóa không?')" 
                                        class="btn btn-sm btn-outline-danger">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-muted">Chưa có đánh giá nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
