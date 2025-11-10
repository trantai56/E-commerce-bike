@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="container">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>Create New Product</h4>
      <a class="btn btn-light btn-sm" href="{{ route('products.index') }}">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>

    <div class="card-body p-4">
      {{-- Hiển thị lỗi --}}
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>⚠ Please fix the following errors:</strong>
          <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
        @csrf

        <!-- Category -->
        <div class="col-md-6">
          <label class="form-label fw-semibold">Category</label>
          <select name="category_id" class="form-select" required>
            <option value="">-- Select category --</option>
            @foreach ($categories as $c)
              <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Name -->
        <div class="col-md-6">
          <label class="form-label fw-semibold">Name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <!-- Description -->
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <!-- Quantity -->
        <div class="col-md-4">
          <label class="form-label fw-semibold">Quantity</label>
          <input type="number" name="quantity" class="form-control" value="{{ old('quantity',0) }}" min="0" required>
        </div>

        <!-- Price -->
        <div class="col-md-4">
          <label class="form-label fw-semibold">Price ($)</label>
          <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price',0) }}" required>
        </div>

        <!-- Image -->
        <div class="col-md-4">
          <label class="form-label fw-semibold">Image</label>
          <input type="file" name="image" class="form-control">
        </div>

        <!-- Features -->
        <div class="col-12">
          <label class="form-label fw-semibold">Features</label>
          <textarea name="features" class="form-control" rows="2" placeholder="E.g: bluetooth 5.0, pin 10h,...">{{ old('features') }}</textarea>
        </div>

        <!-- Button -->
        <div class="col-12 text-end">
          <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Create
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
