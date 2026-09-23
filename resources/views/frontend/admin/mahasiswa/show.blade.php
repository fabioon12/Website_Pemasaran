@extends('layouts.admin')

@section('title', 'Product Details - Sustainable Fashion Archive')

@section('admin-content')
<div class="container-fluid px-0 pb-5">
    {{-- Breadcrumb & Top Bar --}}
    <div class="mb-4 animate__animated animate__fadeIn">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('admin.mahasiswa-produk.index') }}" class="text-decoration-none text-muted small">Products</a></li>
                <li class="breadcrumb-item active small" aria-current="page">Product Details</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.mahasiswa-produk.index') }}" class="btn btn-white border rounded-circle p-2 shadow-sm hover-up">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold mb-0" style="letter-spacing: -1px;">{{ $product->name }}</h2>
                    <span class="text-muted small">ID Produk: #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                @php
                    $statusBadge = [
                        'approved' => 'bg-success text-success',
                        'pending'  => 'bg-warning text-warning',
                        'rejected' => 'bg-danger text-danger',
                    ][$product->status ?? 'pending'] ?? 'bg-secondary text-secondary';
                @endphp
                <span class="badge {{ $statusBadge }} bg-opacity-10 rounded-pill px-3 py-2 fw-bold text-uppercase d-flex align-items-center">
                    Status: {{ $product->status ?? 'PENDING' }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri --}}
        <div class="col-lg-8">
            {{-- Info Umum --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">General Information</h5>
                
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Product Name</label>
                    <div class="p-3 bg-light rounded-3 fw-bold">{{ $product->name }}</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Author / Designer</label>
                    <div class="p-3 bg-light rounded-3">{{ $product->author ?? '-' }}</div>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-bold small text-uppercase text-muted">Description</label>
                    <div class="p-3 bg-light rounded-3" style="min-height: 100px; white-space: pre-line;">{{ $product->description ?? 'No description provided.' }}</div>
                </div>
            </div>

            {{-- Media Gallery (3 Box Display) --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-1">Product Images</h5>
                <p class="text-muted small mb-4">Uploaded photos for main view, alternative angle, and material details.</p>
                
                @php
                    $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
                @endphp

                <div class="row g-3">
                    @for ($i = 0; $i < 3; $i++)
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">
                            {{ $i == 0 ? 'Main Photo' : 'Gallery Photo ' . $i }}
                        </label>
                        <div class="border rounded-4 position-relative overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            @if(!empty($images) && isset($images[$i]))
                                <img src="{{ asset('storage/' . $images[$i]) }}" class="w-100 h-100 object-fit-cover" alt="Product Image">
                            @else
                                <div class="text-center p-3 text-muted">
                                    <i class="bi bi-image fs-3 opacity-50"></i>
                                    <p class="mb-0 small fw-semibold mt-1">No Image</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Spesifikasi Produk --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">Product Specifications</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Year Made</label>
                        <div class="p-3 bg-light rounded-3">{{ $product->year_made ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Color</label>
                        <div class="p-3 bg-light rounded-3">{{ $product->color ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Occasion</label>
                        <div class="p-3 bg-light rounded-3">{{ $product->occasion ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Kelengkapan Karya</label>
                        <div class="p-3 bg-light rounded-3">{{ $product->completeness ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- Measurement Details --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">Measurement Details</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Bust</label>
                        <div class="p-3 bg-light rounded-3 text-center fw-semibold">{{ $product->measure_bust ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Waist</label>
                        <div class="p-3 bg-light rounded-3 text-center fw-semibold">{{ $product->measure_waist ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Hip</label>
                        <div class="p-3 bg-light rounded-3 text-center fw-semibold">{{ $product->measure_hip ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Length</label>
                        <div class="p-3 bg-light rounded-3 text-center fw-semibold">{{ $product->measure_length ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">Pricing & Materials</h5>
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Price per Week</label>
                    <div class="p-3 bg-light rounded-3 fw-bold text-success fs-5">
                        Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-uppercase text-muted">Materials</label>
                    <div class="p-3 bg-light rounded-3">{{ $product->materials ?? '-' }}</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">Organization & Status</h5>
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Inventory Stock</label>
                    <div class="p-3 bg-light rounded-3 fw-bold">{{ $product->stock }} Items</div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-uppercase text-muted">Catalog Visibility</label>
                    <div class="p-3 bg-light rounded-3 d-flex align-items-center justify-content-between">
                        <span class="fw-semibold small">Published to Catalog</span>
                        @if($product->is_published)
                            <span class="badge bg-success bg-opacity-10 text-success fw-bold">YES</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary fw-bold">NO</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-grid gap-2">
                <a href="{{ route('admin.mahasiswa-produk.index') }}" class="btn btn-white border p-3 rounded-pill fw-bold text-center">Back to List</a>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-up { transition: 0.3s; }
    .hover-up:hover { transform: translateY(-3px); }
    .object-fit-cover { object-fit: cover; }
</style>
@endsection