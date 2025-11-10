@extends('layouts.app')

@section('title', 'Liên hệ & Hỗ trợ khách hàng')

@section('content')
<!-- Newsletter -->
<section class="bg-gradient  py-5" style="background: linear-gradient(135deg,#0d6efd,#6610f2);">
    <div class="container text-center">
        <h3 class="fw-bold mb-3 text-dark">Đăng ký để nhận voucher và lịch sale hàng tháng!</h3>
        <p class="mb-4 text-primary">Cập nhật sản phẩm mới và khuyến mãi hot nhất</p>
        <form class="d-flex justify-content-center flex-column flex-sm-row gap-2" action="#" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Nhập email của bạn..." class="form-control form-control-lg rounded-pill" style="max-width:400px;" required>
            <button type="submit" class="btn btn-light btn-lg rounded-pill fw-bold bg-primary text-white">Đăng ký</button>
        </form>
    </div>
</section>

<!-- Contact Section -->
<section class="container py-5">
    <div class="row g-4">
        <!-- Contact Form -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 p-4 h-100">
                <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-paper-plane me-2"></i> Gửi tin nhắn</h4>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" name="name" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nội dung</label>
                        <textarea name="message" rows="5" class="form-control rounded-3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold">
                        <i class="fas fa-paper-plane me-2"></i> Gửi liên hệ
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 p-4 h-100 bg-light">
                <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-headset me-2"></i> Thông tin liên hệ</h4>
                <div class="d-flex align-items-center mb-3">
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <span>TDT Nội An , Phường Chương Mỹ , Hà Nội</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <span>0395580432</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span>support@bikestore.vn</span>
                </div>

                <h5 class="mt-4 fw-bold">Kết nối với chúng tôi</h5>
                <div class="d-flex gap-3 fs-3">
                    <a href="#" class="text-primary"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-danger"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-warning"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>




@endsection
