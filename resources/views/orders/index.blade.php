@extends('layouts.app')

@section('content')
<style>
    body {
        background:
            url("{{ asset('storage/products/back5.jpg') }}") no-repeat center center fixed,
            linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
        background-size: cover;
    }
    .order-row {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 12px;
        margin-bottom: 6px;
        overflow: hidden;
        transition: 0.2s;
    }
    tbody tr.order-row td {
        padding: 12px;
    }
    tbody tr.order-row:hover {
        background: #f8faff;
        border-color: #b6d4fe;
    }
    .star-rating {
        display: inline-flex;
        flex-direction: row-reverse;
        font-size: 2rem;
        justify-content: flex-start;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
        padding: 0 3px;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107; /* vàng */
    }
</style>

<div class="container">
    <h1 class="fw-bold text-primary mb-4">Danh sách đơn hàng</h1>

    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Ngày</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Đã thanh toán</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody class="text-center">
            @foreach($orders as $order)
                @php
                    $totalItems = $order->orderItems->count();
                    $reviewed = $reviewCounts[$order->id] ?? 0;
                @endphp

                <tr class="order-row shadow-sm">
                    <td class="fw-semibold text-dark">{{ $order->id }}</td>
                    <td class="text-capitalize">{{ $order->user->name ?? 'N/A' }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold text-primary">
                        {{ number_format($order->total_amount,0,',','.') }} đ
                    </td>
                    <td>
                        <span class="badge bg-info text-dark text-uppercase">
                            {{ $order->payment_method }}
                        </span>
                    </td>
                    <td>
                        <span class="badge
                            @if($order->status === 'pending') bg-warning text-dark
                            @elseif($order->status === 'shipping') bg-info text-dark
                            @elseif($order->status === 'delivered') bg-success
                            @elseif($order->status === 'cancelled') bg-danger
                            @else bg-secondary
                            @endif">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>
                        @if($order->status === 'paid' || $order->status === 'delivered')
                            <span class="badge bg-success">✔</span>
                        @else
                            <span class="badge bg-danger">✘</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('orders.show',$order->id) }}">
                            Chi tiết
                        </a>

                        {{-- Hiển thị đánh giá --}}
                        @if($order->status === 'delivered' && $totalItems > 0)
                            <button class="btn btn-outline-success btn-sm ms-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reviewModal-{{ $order->id }}">
                                @if($reviewed < $totalItems)
                                    Đánh giá
                                @else
                                    Sửa đánh giá
                                @endif
                            </button>
                        @endif
                    </td>
                </tr>

                <!-- Modal đánh giá -->
                <div class="modal fade" id="reviewModal-{{ $order->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                      <form action="{{ route('reviews.store', $order->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                          <h5 class="modal-title">Đánh giá sản phẩm - Đơn #{{ $order->id }}</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                          @foreach($order->orderItems as $item)
                              @php
                                  $review = \App\Models\Review::where('user_id', auth()->id())
                                      ->where('order_id', $order->id)
                                      ->where('product_id', $item->product_id)
                                      ->first();
                              @endphp

                              <div class="border rounded p-3 mb-3">
                                  <p class="fw-bold">{{ $item->product->name }}</p>

                                  <div class="mb-2">
                                      <label class="form-label d-block">Số sao</label>
                                      <div class="star-rating">
                                          @for ($i = 5; $i >= 1; $i--)
                                              <input type="radio"
                                                     id="star{{ $i }}-{{ $item->product_id }}"
                                                     name="reviews[{{ $item->product_id }}][rating]"
                                                     value="{{ $i }}"
                                                     @if($review && $review->rating == $i) checked @endif
                                                     required />
                                              <label for="star{{ $i }}-{{ $item->product_id }}">★</label>
                                          @endfor
                                      </div>
                                  </div>

                                  <div class="mb-2">
                                      <label class="form-label">Nhận xét</label>
                                      <textarea name="reviews[{{ $item->product_id }}][comment]"
                                                class="form-control"
                                                rows="2"
                                                placeholder="Viết cảm nhận...">{{ $review->comment ?? '' }}</textarea>
                                  </div>
                              </div>
                          @endforeach
                        </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                          <button type="submit" class="btn btn-success">Lưu đánh giá</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
       {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
