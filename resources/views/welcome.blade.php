@extends('layouts.app')

@section('content')
<div class="homepage">

    {{-- Hero Section --}}
    <section class="hero d-flex align-items-center text-center text-white">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3 text-white">Khám phá thế giới xe đạp</h1>
            <p class="lead mb-4 ">
                Xe đạp không chỉ là phương tiện di chuyển, mà còn là người bạn đồng hành trên mọi hành trình.  
                Từ những cung đường thành phố năng động, địa hình thử thách, cho đến những phút giây thư giãn thể thao –  
                chúng tôi mang đến cho bạn trải nghiệm toàn diện và bền bỉ.
            </p>
            <a href="#products" class="btn btn-light btn-lg px-5 rounded-pill text-primary fw-bold">Khám phá ngay</a>
        </div>
    </section>

    {{-- Categories --}}
    <section class="categories py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold text-primary mb-5">Danh mục nổi bật</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="category-card rounded-4 shadow-sm text-white"
                         style="background-image: url('{{ asset('storage/products/thethao.jpg') }}');">
                        <div class="overlay"></div>
                        <h5 class="position-relative">Thể thao</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card rounded-4 shadow-sm text-white"
                         style="background-image: url('{{ asset('storage/products/diahinh.jpg') }}');">
                        <div class="overlay"></div>
                        <h5 class="position-relative">Địa hình</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card rounded-4 shadow-sm text-white"
                         style="background-image: url('{{ asset('storage/products/thanhpho.jpg') }}');">
                        <div class="overlay"></div>
                        <h5 class="position-relative">Thành phố</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-card rounded-4 shadow-sm text-white"
                         style="background-image: url('{{ asset('storage/products/phukien.jpg') }}');">
                        <div class="overlay"></div>
                        <h5 class="position-relative">Phụ kiện</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Products --}}
    <section id="products" class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center text-primary mb-5">Xe đạp bán chạy</h2>
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-4">
                        <div class="card product-card border-0 shadow-sm rounded-4 h-100">
                            <div class="image-container">
                                <img src="{{ asset('storage/'.$product->image) }}" 
                                     class="card-img-top rounded-top" 
                                     alt="{{ $product->name }}">
                                <div class="overlay">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm quick-view">Xem nhanh</a>
                                    
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <h5 class="fw-bold">{{ $product->name }}</h5>
                                <p class="price mb-2">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                                <button 
                                    class="btn btn-primary w-100 rounded-pill add-to-cart" 
                                    data-id="{{ $product->id }}">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Chưa có sản phẩm nào.</p>
                @endforelse
            </div>
        </div>
    </section>

</div>

{{-- CSS --}}
<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}
.hero {
    background: url("{{ asset('storage/products/anhnen.jpg') }}") center/cover no-repeat;
    height: 85vh;
    position: relative;
    border-radius: 5px;
}
.hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: while;
}
.hero .container {
    position: relative;
    z-index: 2;
    color: white;
}
.categories .category-card {
    position: relative;
    height: 200px;
    background-size: cover;
    background-position: center;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease;
}
.categories .category-card .overlay {
    position: absolute;
    inset: 0;
    background: while;
    transition: background .3s ease;
}
.categories .category-card h5 {
    z-index: 2;
}
.categories .category-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
.categories .category-card:hover .overlay {
    background: rgba(255,255,255,0.4)
}
.product-card {
    background: #fff;
    transition: transform .3s ease, box-shadow .3s ease;
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.image-container {
    position: relative;
    height: 220px;
    overflow: hidden;
    border-radius: 1rem 1rem 0 0;
}
.image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}
.image-container:hover img {
    transform: scale(1.15);
}
.image-container .overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(250, 247, 247, 0.88);
    opacity: 0;
    transition: opacity .3s ease;
}
.image-container:hover .overlay {
    opacity: 1;
}
.price {
    font-size: 1.2rem;
    color: #0d6efd;
    font-weight: bold;
}
</style>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".add-to-cart");

    buttons.forEach(btn => {
        btn.addEventListener("click", function(e) {
            e.preventDefault();
            let productId = this.dataset.id;

            fetch(`/cart/add/${productId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã thêm vào giỏ hàng!',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    let cartCount = document.querySelector("#cart-count");
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                }
            })
            .catch(err => console.error(err));
        });
    });
});
</script>
@endsection
