@extends('layouts.app')

@section('title', 'The Archive - Catalogue')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    :root {
        --archive-black: #1a1a1a;
        --archive-gray: #f8f9fa;
        --archive-border: #e0e0e0;
        --nav-height: 80px;
    }

    body { 
        background-color: #ffffff; 
        font-family: 'Inter', sans-serif; 
        color: var(--archive-black);
        -webkit-font-smoothing: antialiased;
        padding-top: 20px; 
    }

    .back-link {
        display: inline-flex; align-items: center; text-decoration: none;
        color: #666; font-size: 0.85rem; font-weight: 600;
        margin-bottom: 30px; transition: 0.2s; text-transform: uppercase; letter-spacing: 1px;
    }
    .back-link:hover { color: #000; transform: translateX(-5px); }

    /* --- SLIDER STYLING --- */
    .image-wrapper {
        border-radius: 8px; overflow: hidden; background-color: #f9f9f9;
        position: sticky; top: 100px;
        aspect-ratio: 3/4;
    }
    .carousel, .carousel-inner, .carousel-item { height: 100%; }
    .product-image { width: 100%; height: 100%; object-fit: cover; }

    /* Tombol Navigasi Slider */
    .carousel-control-prev, .carousel-control-next {
        width: 45px; height: 45px; background: rgba(255,255,255,0.9);
        border-radius: 50%; top: 50%; transform: translateY(-50%);
        color: #000; margin: 0 15px; border: none; transition: 0.3s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .carousel-control-prev-icon, .carousel-control-next-icon { filter: invert(1); width: 20px; }
    .carousel-control-prev:hover, .carousel-control-next:hover { background: #fff; transform: translateY(-50%) scale(1.1); }

    /* --- UI DETAILS --- */
    .product-title { font-weight: 800; font-size: 2.2rem; margin-bottom: 5px; letter-spacing: -0.5px; text-transform: uppercase; }
    .author-name { color: #888; font-size: 0.95rem; margin-bottom: 20px; display: block; letter-spacing: 1px; }
    
    .badge-status {
        font-size: 0.7rem; font-weight: 700; padding: 8px 16px;
        display: inline-block; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 2px;
        border-radius: 4px;
    }
    .badge-available { background-color: #000; color: #fff; }
    .badge-unavailable { background-color: #dc3545; color: #fff; }

    .attr-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
        margin-bottom: 30px; padding: 20px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee;
    }
    .attr-item { display: flex; gap: 15px; align-items: center; }
    .attr-icon { color: #1a1a1a; font-size: 1.2rem; }
    .attr-label { font-size: 0.7rem; color: #888; text-transform: uppercase; font-weight: 700; margin-bottom: 2px; }
    .attr-value { font-size: 0.95rem; font-weight: 600; }

    .section-title { font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 15px; }
    .measurement-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 30px; }
    .measure-card { background: var(--archive-gray); padding: 15px; border-radius: 6px; display: flex; flex-direction: column; }
    .measure-label { font-size: 0.65rem; font-weight: 800; color: #888; text-transform: uppercase; margin-bottom: 4px; }
    .measure-val { font-size: 1.1rem; font-weight: 700; }
    .measure-unit { font-size: 0.65rem; color: #bbb; margin-left: 2px; }

    .section-box { background-color: var(--archive-gray); padding: 25px; border-radius: 8px; margin-bottom: 25px; }
    .info-row { font-size: 0.9rem; display: flex; justify-content: space-between; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 10px; }
    .info-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

    .btn-action-primary {
        background-color: #000; color: #fff; border: none; padding: 15px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.85rem; border-radius: 6px;
        transition: 0.3s; display: block; width: 100%; text-align: center; text-decoration: none;
    }
    .btn-action-primary:hover { background-color: #333; color: #fff; }
</style>

<div class="container pb-5 mt-4">
    {{-- Tautan Kembali ke Katalog Landingpage --}}
    <a href="{{ route('catalog.index') }}" class="back-link">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
    </a>

    <div class="row g-5">
        {{-- KOLOM KIRI: SLIDER GAMBAR --}}
        <div class="col-lg-6">
            <div class="image-wrapper shadow-sm">
                @php
                    // Memeriksa format gambar tunggal atau JSON array
                    $images = [];
                    if (isset($product->images)) {
                        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                    } elseif (isset($product->image)) {
                        $images = [$product->image];
                    }
                    $images = !empty($images) ? $images : [];
                @endphp

                <div id="productCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        @forelse($images as $idx => $img)
                            <div class="carousel-item {{ $idx == 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $img) }}" class="product-image" alt="{{ $product->name }}">
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <div class="d-flex align-items-center justify-content-center bg-light h-100 text-muted fw-semibold">
                                    Tidak Ada Gambar
                                </div>
                            </div>
                        @endforelse
                    </div>

                    @if(count($images) > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DETAIL PRODUK --}}
        <div class="col-lg-6">
            <div class="ps-lg-2">
                <h1 class="product-title">{{ $product->name }}</h1>
                <span class="author-name">Author: {{ strtoupper($product->author ?? 'Koleksi Katalog') }}</span>

                <p class="product-description text-secondary mb-4 leading-relaxed">
                    {{ $product->description ?? 'Tidak ada deskripsi rinci untuk produk ini.' }}
                </p>

                {{-- ATRIBUT UTAMA --}}
                <div class="attr-grid">
                    <div class="attr-item">
                        <i class="bi bi-calendar3 attr-icon"></i>
                        <div>
                            <div class="attr-label">Tahun Pembuatan</div>
                            <div class="attr-value">{{ $product->year_made ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="attr-item">
                        <i class="bi bi-palette attr-icon"></i>
                        <div>
                            <div class="attr-label">Warna</div>
                            <div class="attr-value">{{ ucfirst($product->color ?? 'N/A') }}</div>
                        </div>
                    </div>
                    <div class="attr-item">
                        <i class="bi bi-stars attr-icon"></i>
                        <div>
                            <div class="attr-label">Kategori / Acara</div>
                            <div class="attr-value">{{ ucfirst($product->occasion ?? 'Umum') }}</div>
                        </div>
                    </div>
                    <div class="attr-item">
                        <i class="bi bi-patch-check-fill attr-icon text-success"></i>
                        <div>
                            <div class="attr-label">Kelengkapan</div>
                            <div class="attr-value">{{ ucfirst($product->completeness ?? 'Set Lengkap') }}</div>
                        </div>
                    </div>
                </div>

                {{-- RINCIAN UKURAN --}}
                <h3 class="section-title">Detail Ukuran (Measurement)</h3>
                <div class="measurement-grid">
                    <div class="measure-card">
                        <span class="measure-label">Bust (Lingkar Dada)</span>
                        <div><span class="measure-val">{{ $product->measure_bust ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Waist (Lingkar Pinggang)</span>
                        <div><span class="measure-val">{{ $product->measure_waist ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Hip (Lingkar Pinggul)</span>
                        <div><span class="measure-val">{{ $product->measure_hip ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Panjang Gaun/Bawahan</span>
                        <div><span class="measure-val">{{ $product->measure_length ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                </div>

                {{-- SPESIFIKASI TEKNIS --}}
                <div class="section-box">
                    <h3 class="section-title">Informasi Tambahan</h3>
                    <div class="info-row">
                        <span class="text-muted">Komposisi Bahan / Material</span>
                        <span class="fw-bold">{{ $product->materials ?? 'Bahan Premium' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="text-muted">Status Jumlah / Stok</span>
                        <span class="fw-bold">{{ $product->stock }} Unit</span>
                    </div>
                </div>
                                <div class="reviews-section mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h3 class="section-title mb-0">Ulasan Pemesan</h3>
                        <span class="badge bg-dark rounded-pill">{{ $product->comments->count() }}</span>
                    </div>

                    {{-- DAFTAR ULASAN YANG SUDAH MASUK --}}
                    <div class="comment-list mb-4">
                        @forelse($product->comments as $comment)
                        <div class="comment-item p-3 mb-3 rounded-3 bg-white border border-light-subtle shadow-sm transition-all position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                {{-- Profil User & Nama --}}
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle-sm bg-dark text-white fw-bold d-flex align-items-center justify-content-center rounded-circle shadow-xs" 
                                        style="width: 34px; height: 34px; font-size: 0.75rem; letter-spacing: -0.5px;">
                                        {{ strtoupper(substr($comment->user->name ?? 'C', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="fw-bold text-dark mb-0" style="font-size: 0.85rem; letter-spacing: -0.2px;">
                                                {{ $comment->user->name ?? 'Customer' }}
                                            </span>
                                            @if(auth()->check() && $comment->user_id === auth()->id())
                                                <span class="badge bg-dark-subtle text-dark border border-dark-subtle rounded-pill px-2" style="font-size: 0.55rem; font-weight: 600;">
                                                    Anda
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-muted d-block" style="font-size: 0.65rem; font-weight: 500;">
                                            {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Rating Bintang --}}
                                <div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill bg-light border border-light-subtle">
                                    <i class="bi bi-star-fill text-warning" style="font-size: 0.65rem;"></i>
                                    <span class="fw-bold text-dark" style="font-size: 0.75rem;">{{ $comment->rating ?? 5 }}.0</span>
                                </div>
                            </div>

                            {{-- Isi Pesan Ulasan --}}
                            <p class="text-secondary mb-0 pt-1" style="font-size: 0.85rem; line-height: 1.6; font-weight: 400;">
                                {{ $comment->content }}
                            </p>
                        </div>
                            @empty
                                <div class="text-center py-4 text-muted bg-light rounded border">
                                    <i class="bi bi-chat-left-text fs-3 opacity-50 d-block mb-2"></i>
                                    <span class="small d-block">Belum ada ulasan untuk produk ini.</span>
                                </div>
                            @endforelse
                        </div>

                        {{-- FORM / STATUS KONDISIONAL BERDASARKAN STATUS USER --}}
                        @auth
                            @php
                                $hasCommented = $product->comments->contains('user_id', auth()->id());
                            @endphp

                            @if(!$hasCommented)
                                {{-- Form jika user belum berkomentar --}}
                                <div class="card p-3 bg-light border-0 shadow-sm">
                                    <h6 class="fw-bold mb-3 small">Tulis Ulasan Anda</h6>
                                    <form action="{{ route('mahasiswa.catalog.comment.store', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-2">
                                            <textarea name="content" class="form-control form-control-sm" rows="3" placeholder="Tulis ulasan Anda..." required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Berikan Rating:</label>
                                            <select name="rating" class="form-select form-select-sm">
                                                <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                                <option value="3">⭐⭐⭐ (3/5)</option>
                                                <option value="2">⭐⭐ (2/5)</option>
                                                <option value="1">⭐ (1/5)</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm w-100 fw-semibold" style="font-size: 0.75rem;">
                                            KIRIM ULASAN
                                        </button>
                                    </form>
                                </div>
                            @else
                                {{-- Notifikasi jika user sudah berkomentar --}}
                                <div class="text-center">
                                    <span class="badge bg-light text-dark border py-2 px-3 fw-normal w-100" style="font-size: 0.85rem;">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i> Anda telah memberikan ulasan
                                    </span>
                                </div>
                            @endif
                        @else
                            {{-- Tombol Login jika belum terautentikasi --}}
                            <div class="text-center">
                                <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm w-100" style="font-size: 0.75rem;">
                                    LOG IN UNTUK MEMBERI ULASAN
                                </a>
                            </div>
                        @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection