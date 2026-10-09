@extends('layouts.admin')

@section('title', $product->name . ' - Detail Produk Mahasiswa')

@section('admin-content')
<div class="container-fluid px-0">
    {{-- Header & Navigation --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 animate__animated animate__fadeIn">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.mahasiswa-produk.review') }}" class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0" style="letter-spacing: -1px;">Detail Submisi Karya</h2>
                <p class="text-muted small mb-0">Tinjau informasi detail produk sebelum melakukan tindakan verifikasi.</p>
            </div>
        </div>

        {{-- Verification Quick Actions --}}
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('admin.mahasiswa-produk.reject', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-semibold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menolak karya ini?')">
                    <i class="bi bi-x-lg me-1"></i> Tolak
                </button>
            </form>
            <form action="{{ route('admin.mahasiswa-produk.approve', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menyetujui karya ini?')">
                    <i class="bi bi-check-lg me-1"></i> Setujui & Terbitkan
                </button>
            </form>
        </div>
    </div>

    {{-- Notification Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Left Column: Product Gallery & Student Info --}}
        <div class="col-lg-5">
            {{-- Image Gallery Card --}}
            <div class="card border-0 shadow-sm p-3 mb-4" style="border-radius: 24px; background: #fff;">
                @php
                    $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
                    $images = is_array($images) ? $images : [];
                    $firstImg = !empty($images) ? asset('storage/' . $images[0]) : 'https://ui-avatars.com/api/?name='.urlencode($product->name).'&background=000&color=fff';
                @endphp

                {{-- Main Image --}}
                <div class="rounded-4 bg-light shadow-sm position-relative overflow-hidden mb-3" style="width: 100%; height: 380px;">
                    <img id="mainDetailImage" src="{{ $firstImg }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                </div>

                {{-- Thumbnails --}}
                @if(count($images) > 1)
                    <div class="row g-2">
                        @foreach($images as $index => $img)
                            @php $thumbUrl = asset('storage/' . $img); @endphp
                            <div class="col-3">
                                <div class="rounded-3 bg-light border overflow-hidden cursor-pointer gallery-thumb {{ $loop->first ? 'active-thumb' : '' }}" 
                                     style="height: 75px; cursor: pointer;" 
                                     onclick="changeMainImage('{{ $thumbUrl }}', this)">
                                    <img src="{{ $thumbUrl }}" class="w-100 h-100" style="object-fit: cover;" alt="Gallery {{ $index + 1 }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Applicant / Student Card --}}
            <div class="card border-0 shadow-sm p-4" style="border-radius: 24px; background: #fff;">
                <h6 class="fw-bold text-uppercase text-muted small mb-3">Informasi Pengaju (Mahasiswa)</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 52px; height: 52px;">
                        {{ strtoupper(substr($product->user->name ?? 'M', 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">{{ $product->user->name ?? 'Nama Mahasiswa' }}</h6>
                        <p class="text-muted small mb-1">{{ $product->user->email ?? 'email@mahasiswa.ac.id' }}</p>
                        <span class="badge bg-light text-dark border rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                            User ID: #{{ $product->user_id }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Detailed Product Attributes --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 24px; background: #fff;">
                
                {{-- Status Badges --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.8rem;">
                        <i class="bi bi-clock me-1"></i> STATUS: PENDING REVIEW
                    </span>
                    <span class="badge bg-{{ $product->is_published ? 'success' : 'secondary' }} rounded-pill px-3 py-2">
                        {{ $product->is_published ? 'Published' : 'Unpublished' }}
                    </span>
                </div>

                {{-- Title & Category --}}
                <h2 class="fw-bold mb-1">{{ $product->name }}</h2>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>
                    <span class="text-muted small">• Terdaftar {{ $product->created_at ? $product->created_at->diffForHumans() : '-' }}</span>
                </div>

                {{-- Price & Stock --}}
                <div class="p-3 bg-light rounded-4 mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted d-block small">Harga Sewa / Minggu</span>
                        <h3 class="fw-bold text-success mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                    </div>
                    <div class="text-end border-start ps-4">
                        <span class="text-muted d-block small">Stok Tersedia</span>
                        <h4 class="fw-bold mb-0">{{ $product->stock ?? 1 }} Pcs</h4>
                    </div>
                </div>

                {{-- Key Specifications Table --}}
                <h6 class="fw-bold text-uppercase text-muted small mb-3">Spesifikasi Karya</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered border-light-subtle align-middle" style="font-size: 0.9rem;">
                        <tbody>
                            <tr>
                                <td class="bg-light text-muted fw-semibold" style="width: 35%;">Penulis / Designer</td>
                                <td class="fw-medium">{{ $product->author ?? ($product->user->name ?? '-') }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light text-muted fw-semibold">Tahun Pembuatan</td>
                                <td class="fw-medium">{{ $product->year_made ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light text-muted fw-semibold">Warna Utama</td>
                                <td class="fw-medium">{{ $product->color ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light text-muted fw-semibold">Kategori Acara (Occasion)</td>
                                <td class="fw-medium">{{ $product->occasion ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light text-muted fw-semibold">Bahan (Materials)</td>
                                <td class="fw-medium">{{ $product->materials ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light text-muted fw-semibold">Kelengkapan Paket</td>
                                <td class="fw-medium">{{ $product->completeness ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Measurement Specs --}}
                <h6 class="fw-bold text-uppercase text-muted small mb-3">Ukuran / Size Chart (Inches)</h6>
                <div class="row g-2 text-center mb-4">
                    <div class="col-3">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="d-block text-muted small">Bust</span>
                            <strong class="fs-6">{{ $product->measure_bust ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="d-block text-muted small">Waist</span>
                            <strong class="fs-6">{{ $product->measure_waist ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="d-block text-muted small">Hip</span>
                            <strong class="fs-6">{{ $product->measure_hip ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-3 border rounded-4 bg-light">
                            <span class="d-block text-muted small">Length</span>
                            <strong class="fs-6">{{ $product->measure_length ?? '-' }}</strong>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <h6 class="fw-bold text-uppercase text-muted small mb-2">Deskripsi Produk</h6>
                <div class="p-3 bg-light rounded-4 text-secondary" style="font-size: 0.9rem; white-space: pre-line; line-height: 1.6;">
                    {{ $product->description ?? 'Tidak ada deskripsi rinci untuk produk ini.' }}
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .gallery-thumb { 
        transition: all 0.2s ease; 
        opacity: 0.6;
        border: 2px solid transparent !important;
    }
    .gallery-thumb:hover, .gallery-thumb.active-thumb { 
        opacity: 1; 
        border-color: #000 !important;
    }
</style>

<script>
    function changeMainImage(src, element) {
        document.getElementById('mainDetailImage').src = src;
        
        // Toggle active style on thumbnails
        document.querySelectorAll('.gallery-thumb').forEach(thumb => {
            thumb.classList.remove('active-thumb');
        });
        element.classList.add('active-thumb');
    }
</script>
@endsection