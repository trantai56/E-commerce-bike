<div class="tv-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="tv-title mb-0">Lịch sử mua hàng gần đây</h5>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3">
            Xem tất cả đơn
        </a>
    </div>

    @if(($orders ?? collect())->isEmpty())
        <div class="p-4 text-center text-muted border rounded-3 bg-light">
            Bạn chưa có đơn hàng nào.
        </div>
    @else
        <div class="table-responsive">
            <table class="table tv-table table-hover align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ngày</th>
                        <th>Tổng</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr>
                            <td><span class="badge bg-primary">{{ $o->id }}</span></td>
                            <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold text-success">{{ number_format($o->total_amount,0,',','.') }} đ</td>
                            <td class="text-uppercase">{{ $o->payment_method }}</td>
                            <td>
                                <span class="badge px-3 py-2 rounded-pill
                                    @if($o->status === 'paid') bg-success
                                    @elseif($o->status === 'pending') bg-warning text-dark
                                    @elseif($o->status === 'failed') bg-danger
                                    @else bg-secondary @endif">
                                    {{ ucfirst($o->status) }}
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-info btn-sm rounded-pill px-3" href="{{ route('admin.orders.show', $o->id) }}">
                                    Xem
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
