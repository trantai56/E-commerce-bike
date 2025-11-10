@extends('layouts.app')
@section('title','Xác thực email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card bg-transparent border-0">
            <div class="card-body p-4 text-center">
                <h2 class="fw-bold mb-3 text-white">📧 Xác thực Email</h2>

                <p class="lead-soft mb-2">
                    Chúng tôi đã gửi liên kết xác thực đến
                    <span class="badge bg-soft px-2 py-1">{{ auth()->user()->email }}</span>.
                </p>
                <p class="helper-line mb-3">Vui lòng kiểm tra hộp thư (kể cả mục Spam).</p>

                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-gold px-4">Gửi lại email xác thực</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .lead-soft{ color:#eaf2ff; font-size:1.05rem; }
    .helper-line{ color:#cfe1ff; }
    .bg-soft{ background:#203a63; color:#f6fbff; border:1px solid #335a94; }
</style>
@endpush
