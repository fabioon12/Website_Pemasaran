@extends('layouts.admin')

@section('title', 'Review Student Products - Sustainable Fashion Archive')

@section('admin-content')
<div class="container-fluid px-0">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 animate__animated animate__fadeIn">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -1px;">Review Student Submissions</h2>
            <p class="text-muted small mb-0">Verifikasi dan kurasi karya produk yang diajukan oleh mahasiswa.</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.mahasiswa-produk.review') }}" method="GET" class="input-group shadow-sm rounded-pill bg-white overflow-hidden border">
                <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-0 small" placeholder="Cari judul / nama mahasiswa..." value="{{ request('search') }}" style="font-size: 0.85rem;">
            </form>
            
            <a href="{{ route('admin.mahasiswa-produk.index') }}" class="btn btn-dark shadow-sm px-4 rounded-pill fw-semibold small d-flex align-items-center gap-2">
                <i class="bi bi-patch-check"></i>
                <span class="d-none d-sm-inline">Approved Archive</span>
            </a>
        </div>
    </div>

    {{-- Flash Alert Notification --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Quick Overview Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Menunggu Review</p>
                        <h4 class="fw-bold mb-0">{{ $pendingProducts->total() }} Items</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Mahasiswa Pengaju</p>
                        <h4 class="fw-bold mb-0">{{ $pendingProducts->unique('user_id')->count() }} Orang</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Pengajuan Terkini</p>
                        <h4 class="fw-bold mb-0" style="font-size: 1.1rem;">
                            {{ $pendingProducts->first() ? $pendingProducts->first()->created_at->diffForHumans() : '-' }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Section --}}
    <div class="card border-0 shadow-sm" style="border-radius: 24px; background: #fff;">
        <div class="card-body p-0">
            <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="fw-bold mb-0">Submissions Queue</h5>
                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold" style="font-size: 0.75rem;">
                    <i class="bi bi-dot"></i> Needs Action
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="bg-light bg-opacity-50">
                            <th class="ps-4 py-3 text-muted small fw-bold border-0">PRODUCT</th>
                            <th class="py-3 text-muted small fw-bold border-0">STUDENT / APPLICANT</th>
                            <th class="py-3 text-muted small fw-bold border-0">SUBMITTED DATE</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">PRICE & STOCK</th>
                            <th class="pe-4 py-3 text-muted small fw-bold border-0 text-end">VERIFICATION ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingProducts as $p)
                        <tr style="border-bottom: 1px solid #f8f9fa !important;">
                            {{-- Product Details --}}
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center gap-3">
                                    @php
                                        $images = is_array($p->images) ? $p->images : json_decode($p->images, true);
                                        $imagePath = (!empty($images) && isset($images[0])) 
                                            ? asset('storage/' . $images[0]) 
                                            : 'https://ui-avatars.com/api/?name='.urlencode($p->name).'&background=000&color=fff';
                                    @endphp
                                    <div class="rounded-4 bg-light shadow-sm flex-shrink-0" style="width: 55px; height: 55px; background: url('{{ $imagePath }}') center/cover;"></div>
                                    <div>
                                        <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $p->name }}</div>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.7rem;">
                                            {{ $p->category->name ?? 'Uncategorized' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Student Profile --}}
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($p->user->name ?? 'M', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">{{ $p->user->name ?? 'Mahasiswa' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $p->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Submission Date --}}
                            <td class="py-4">
                                <div class="small fw-semibold text-dark">{{ $p->created_at->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $p->created_at->format('H:i') }} WIB</div>
                            </td>

                            {{-- Price & Stock --}}
                            <td class="text-center py-4">
                                <div class="fw-bold small text-dark">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Stock: {{ $p->stock }} pcs</div>
                            </td>

                            {{-- Verification Buttons --}}
                            <td class="pe-4 py-4 text-end">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    {{-- Quick View Modal Trigger --}}
                                    <button type="button" class="btn btn-light border btn-sm rounded-circle shadow-sm hover-up" data-bs-toggle="modal" data-bs-target="#previewModal{{ $p->id }}" title="Quick Preview">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    {{-- Approve Action --}}
                                    <form action="{{ route('admin.mahasiswa-produk.approve', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm hover-up fw-semibold" style="font-size: 0.8rem;" onclick="return confirm('Apakah Anda yakin ingin menyetujui produk ini untuk diterbitkan?')">
                                            <i class="bi bi-check-lg me-1"></i> Approve
                                        </button>
                                    </form>

                                    {{-- Reject Action --}}
                                    <form action="{{ route('admin.mahasiswa-produk.reject', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm hover-up fw-semibold" style="font-size: 0.8rem;" onclick="return confirm('Tolak pengajuan produk karya mahasiswa ini?')">
                                            <i class="bi bi-x-lg me-1"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Quick Preview --}}
                        <div class="modal fade" id="previewModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
                                    <div class="modal-header border-0 p-4 pb-0">
                                        <h5 class="modal-title fw-bold">Detail Submission Karya</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            {{-- Kolom Kiri: Galeri Foto Karya --}}
                                            <div class="col-lg-5">
                                                {{-- Foto Utama --}}
                                                <div class="rounded-4 bg-light shadow-sm mb-3 position-relative overflow-hidden" style="width: 100%; height: 320px;">
                                                    @php
                                                        $firstImg = is_array($p->images) && count($p->images) > 0 ? asset('storage/' . $p->images[0]) : (is_string($p->images) ? asset('storage/' . json_decode($p->images)[0] ?? $imagePath) : $imagePath);
                                                    @endphp
                                                    <img src="{{ $firstImg }}" alt="{{ $p->name }}" class="w-100 h-100" style="object-fit: cover;">
                                                </div>

                                                {{-- Gallery Thumbnails (Jika ada lebih dari 1 gambar) --}}
                                                @php
                                                    $galleryImages = is_string($p->images) ? json_decode($p->images, true) : (is_array($p->images) ? $p->images : []);
                                                @endphp
                                                @if(!empty($galleryImages) && count($galleryImages) > 1)
                                                    <div class="row g-2">
                                                        @foreach($galleryImages as $index => $img)
                                                            <div class="col-4">
                                                                <div class="rounded-3 bg-light border overflow-hidden" style="height: 80px;">
                                                                    <img src="{{ asset('storage/' . $img) }}" class="w-100 h-100" style="object-fit: cover;" alt="Gallery {{ $index + 1 }}">
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Kolom Kanan: Detail Informasi Karya --}}
                                            <div class="col-lg-7">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.75rem;">
                                                        STATUS: PENDING REVIEW
                                                    </span>
                                                    <span class="badge bg-{{ $p->is_published ? 'success' : 'secondary' }} rounded-pill px-3 py-2">
                                                        {{ $p->is_published ? 'Catalog Published' : 'Draft / Unlisted' }}
                                                    </span>
                                                </div>

                                                <h3 class="fw-bold mb-1">{{ $p->name }}</h3>
                                                <p class="text-muted small mb-2">Oleh: <strong class="text-dark">{{ $p->author ?? ($p->user->name ?? '-') }}</strong></p>
                                                
                                                <h4 class="fw-bold text-success mb-3">Rp {{ number_format($p->price, 0, ',', '.') }} <span class="fs-6 text-muted fw-normal">/ week</span></h4>

                                                {{-- Metadata Utama --}}
                                                <div class="p-3 bg-light rounded-4 mb-3" style="font-size: 0.85rem;">
                                                    <div class="row g-2">
                                                        <div class="col-6"><strong>Pengaju (User):</strong> {{ $p->user->name ?? '-' }}</div>
                                                        <div class="col-6"><strong>Stok:</strong> {{ $p->stock ?? 1 }} pcs</div>
                                                        <div class="col-6"><strong>Tahun Pembuatan:</strong> {{ $p->year_made ?? '-' }}</div>
                                                        <div class="col-6"><strong>Tanggal Pengajuan:</strong> {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : '-' }}</div>
                                                        <div class="col-6"><strong>Warna:</strong> {{ $p->color ?? '-' }}</div>
                                                        <div class="col-6"><strong>Acara / Occasion:</strong> {{ $p->occasion ?? '-' }}</div>
                                                        <div class="col-12"><strong>Bahan / Materials:</strong> {{ $p->materials ?? '-' }}</div>
                                                        <div class="col-12"><strong>Kelengkapan Karya:</strong> {{ $p->completeness ?? '-' }}</div>
                                                    </div>
                                                </div>

                                                {{-- Ukuran (Measurement Details) --}}
                                                <div class="mb-3">
                                                    <h6 class="fw-bold small text-uppercase text-muted mb-2">Ukuran Detail (Inches):</h6>
                                                    <div class="row g-2 text-center" style="font-size: 0.8rem;">
                                                        <div class="col-3">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <span class="d-block text-muted small">Bust</span>
                                                                <strong>{{ $p->measure_bust ?? '-' }}</strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <span class="d-block text-muted small">Waist</span>
                                                                <strong>{{ $p->measure_waist ?? '-' }}</strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <span class="d-block text-muted small">Hip</span>
                                                                <strong>{{ $p->measure_hip ?? '-' }}</strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="p-2 border rounded-3 bg-white">
                                                                <span class="d-block text-muted small">Length</span>
                                                                <strong>{{ $p->measure_length ?? '-' }}</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Deskripsi --}}
                                                <h6 class="fw-bold small text-uppercase text-muted mb-1">Deskripsi Karya:</h6>
                                                <p class="text-secondary small mb-0" style="white-space: pre-line; max-height: 120px; overflow-y: auto;">
                                                    {{ $p->description ?? 'Tidak ada deskripsi yang terlampir.' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer border-0 p-4 pt-0 d-flex justify-content-end gap-2">
                                        <form action="{{ route('admin.mahasiswa-produk.reject', $p->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4" onclick="return confirm('Tolak produk ini?')">Tolak Karya</button>
                                        </form>
                                        <form action="{{ route('admin.mahasiswa-produk.approve', $p->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success rounded-pill px-4" onclick="return confirm('Setujui produk ini?')">Setujui & Publikasikan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Modal --}}

                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-inbox text-muted display-4"></i>
                                    <p class="text-muted mt-2 mb-0">Tidak ada pengajuan produk mahasiswa yang menunggu direview.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center py-4 border-top">
                <div class="admin-pagination">
                    {{ $pendingProducts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-up { transition: all 0.2s ease; }
    .hover-up:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.08) !important; }

    /* Customizing Pagination Style */
    .admin-pagination .pagination {
        margin-bottom: 0;
        gap: 5px;
    }
    .admin-pagination .page-item .page-link {
        border-radius: 8px !important;
        border: none;
        background: #f8f9fa;
        color: #333;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 8px 16px;
    }
    .admin-pagination .page-item.active .page-link {
        background-color: #000;
        color: #fff;
    }
    .admin-pagination .page-link:focus {
        box-shadow: none;
    }
</style>
@endsection