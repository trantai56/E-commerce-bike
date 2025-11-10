@extends('layouts.app')
@section('title','Chi tiết đơn #'.$order->id)

@section('content')
<style>
  .detail-card {
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-bottom: 1rem;
  }
  .detail-card .card-body p {
      margin-bottom: 8px;
      font-size: 0.95rem;
  }
  .status-select {
      border-radius: 20px;
      border: 1px solid #0d6efd;
      background: #fff;
      color: #0d6efd;
      font-weight: 500;
  }
</style>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary">Chi tiết đơn #{{ $order->id }}</h2>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">
          ⬅ Quay lại
      </a>
  </div>

  {{-- ✅ Thông tin đơn hàng --}}
  <div class="card detail-card">
    <div class="card-body">
      <p><strong>Khách:</strong> {{ $order->user->name ?? 'N/A' }}</p>
      <p><strong>Ngày:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
      <p><strong>Tổng tiền:</strong> 
        <span class="fw-bold text-primary">
          {{ number_format($order->total_amount,0,',','.') }} đ
        </span>
      </p>
      <p><strong>Thanh toán:</strong> {{ strtoupper($order->payment_method) }}</p>
      <p><strong>Trạng thái:</strong> 
        <span class="badge bg-light text-primary border border-primary">
          {{ ucfirst($order->status) }}
        </span>
      </p>
    </div>
  </div>

  {{-- ✅ Danh sách sản phẩm --}}
  <div class="card detail-card">
    <div class="card-body">
      <h5 class="fw-bold text-dark mb-3">Sản phẩm trong đơn</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Sản phẩm</th>
              <th>Đơn giá</th>
              <th>Số lượng</th>
              <th>Thành tiền</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $idx => $it)
              <tr>
                <td>{{ $idx+1 }}</td>
                <td>{{ $it->product->name ?? ('SP#'.$it->product_id) }}</td>
                <td>{{ number_format($it->price,0,',','.') }} đ</td>
                <td>{{ $it->quantity }}</td>
                <td class="fw-bold text-primary">
                  {{ number_format($it->price * $it->quantity,0,',','.') }} đ
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ✅ Form cập nhật trạng thái --}}
  <div class="card detail-card">
    <div class="card-body">
      <form action="{{ route('admin.orders.updateStatus',$order->id) }}" method="POST">
        @csrf @method('PATCH')
        <div class="row g-2">
          <div class="col-md-4">
            <select name="status" class="form-select status-select">
              @foreach(['pending','processing','shipping','delivered','cancelled'] as $st)
                <option value="{{ $st }}" @selected($order->status===$st)>
                  {{ ucfirst($st) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <button class="btn btn-primary">Cập nhật trạng thái</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
