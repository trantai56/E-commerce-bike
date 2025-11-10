@extends('layouts.app')

@section('title', 'Về Chúng Tôi - Xe Đạp Nhập Khẩu')

@push('styles')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-Ho6l0DztxLM+HjpD6J1eBfZ4LkW4b6/Y1eXOg5c0v7mR6gkZV+zLk8DkvpP6UvKZQjU19k3P1e6L1EjR5vPB2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
/* Hero */
.hero {
    position: relative;
}
.hero .overlay {
    z-index: 1;
}
.hero .container {
    z-index: 2;
}
.hero h1 {
    color: #ffffff;
}
.hero p {
    color: #d0e6ff;
}

/* Features */
.transition-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.feature-icon {
    font-size: 2rem;
    width: 60px;
    height: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    margin-bottom: 15px;
    color: #fff;
}
.feature {
    text-align: center;
    padding: 30px 15px;
    background: #f0f8ff;
    border-radius: 12px;
}

/* Team */
.team-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.team-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Responsive */
@media(max-width:767px){
    .hero {
        padding: 100px 15px;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero position-relative text-center d-flex align-items-center" style="height: 450px; background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXvI3lbmZjyb0DNcSUQUZswCq1CxK94hcMpQ&s') center/cover no-repeat;">
    <div class="overlay position-absolute w-100 h-100" style="background: rgba(0,0,0,0.5); top:0; left:0;"></div>
    <div class="container position-relative">
        <h1 class="display-4 fw-bold">Về Chúng Tôi</h1>
        <p class="lead">Trải nghiệm mua xe đạp nhập khẩu chất lượng, đáng tin cậy và hiện đại nhất.</p>
    </div>
</section>

<!-- Features Section -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#0d6efd;">Tại sao chọn chúng tôi?</h2>
        <p class="text-muted">Cam kết mang đến trải nghiệm mua sắm tốt nhất</p>
    </div>
    <div class="row g-4">
        @php
            $features = [
                ['icon'=>'fa-solid fa-award','title'=>'Chất lượng đảm bảo','desc'=>'100% sản phẩm chính hãng từ các thương hiệu uy tín','color'=>'#0d6efd'],
                ['icon'=>'fa-solid fa-truck-fast','title'=>'Giao hàng nhanh','desc'=>'Toàn quốc 24–48h, miễn phí từ 500k','color'=>'#198754'],
                ['icon'=>'fa-solid fa-headset','title'=>'Hỗ trợ 24/7','desc'=>'Đội ngũ tư vấn nhiệt tình, chuyên nghiệp','color'=>'#0dcaf0'],
                ['icon'=>'fa-solid fa-arrows-rotate','title'=>'Đổi trả dễ dàng','desc'=>'Chính sách đổi trả trong 30 ngày, không điều kiện','color'=>'#ffc107'],
            ];
        @endphp
        @foreach($features as $feature)
        <div class="col-md-3">
            <div class="feature transition-hover h-100">
                <div class="feature-icon mb-3" style="background-color: {{ $feature['color'] }};">
                    <i class="{{ $feature['icon'] }}"></i>
                </div>
                <h5 class="fw-bold">{{ $feature['title'] }}</h5>
                <p class="text-muted">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- About Section -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#0d6efd;">Về thương hiệu chúng tôi</h2>
        <p class="text-muted">Chúng tôi cung cấp xe đạp nhập khẩu chất lượng cao và trải nghiệm mua sắm tuyệt vời</p>
    </div>
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <img src="https://png.pngtree.com/thumb_back/fh260/background/20230613/pngtree-electric-bicycle-on-the-background-of-nature-norway-photo-image_3079453.jpg" alt="Xe đạp nhập khẩu">
        </div>
        <div class="col-md-6">
            <p>Chúng tôi chuyên cung cấp các dòng xe đạp nhập khẩu từ Châu Âu và Nhật Bản, với hơn 10 năm kinh nghiệm. Cam kết chất lượng và dịch vụ tận tâm cho khách hàng.</p>
            <p>Không chỉ là bán xe, chúng tôi xây dựng cộng đồng đam mê đạp xe, tổ chức sự kiện và hỗ trợ kỹ thuật để mỗi chuyến đi của bạn luôn an toàn và vui vẻ.</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#0d6efd;">Đội ngũ của chúng tôi</h2>
        <p class="text-muted">Những con người đam mê xe đạp và phục vụ khách hàng tận tâm</p>
    </div>
    <div class="row g-4">
        @php
            $team = [
                ['name'=>'Nguyễn Văn A','role'=>'CEO & Founder','img'=>'https://randomuser.me/api/portraits/men/32.jpg'],
                ['name'=>'Trần Thị B','role'=>'Giám đốc kinh doanh','img'=>'https://randomuser.me/api/portraits/women/44.jpg'],
                ['name'=>'Lê Văn C','role'=>'Trưởng phòng kỹ thuật','img'=>'https://randomuser.me/api/portraits/men/55.jpg'],
                ['name'=>'Phạm Thị D','role'=>'Chăm sóc khách hàng','img'=>'https://randomuser.me/api/portraits/women/66.jpg'],
            ];
        @endphp
        @foreach($team as $member)
        <div class="col-md-3 text-center">
            <div class="card border-0 shadow-sm team-card h-100" style="background: #e6f0ff; border-radius: 20px; transition: all 0.3s ease;">
                <img src="{{ $member['img'] }}" class="card-img-top rounded-circle mx-auto mt-3" style="width:150px;" alt="{{ $member['name'] }}">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $member['name'] }}</h5>
                    <p class="text-muted">{{ $member['role'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
