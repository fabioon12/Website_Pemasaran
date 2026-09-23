@extends('layouts.admin')

@section('title', 'Student Products - Sustainable Fashion Archive')

@section('admin-content')
<div class="container-fluid px-0">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-5 animate__animated animate__fadeIn">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -1px;">Student Archive Products</h2>
            <p class="text-muted small mb-0">Daftar produk karya mahasiswa yang telah disetujui & dipublikasikan.</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.mahasiswa-produk.index') }}" method="GET" class="input-group shadow-sm rounded-pill bg-white overflow-hidden border">
                <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-0 small" placeholder="Cari produk / mahasiswa..." value="{{ request('search') }}" style="font-size: 0.85rem;">
            </form>
            
            <button onclick="exportToExcel()" class="btn btn-outline-success shadow-sm px-4 rounded-pill fw-semibold small d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel"></i>
                <span class="d-none d-sm-inline">Export Excel</span>
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-mortarboard-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Produk Mahasiswa</p>
                        <h4 class="fw-bold mb-0">{{ $products->total() }} Items</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-patch-check-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Status Produk</p>
                        <h4 class="fw-bold mb-0 text-success">Verified & Live</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-person-workspace fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Kontributor Aktif</p>
                        <h4 class="fw-bold mb-0">{{ $totalStudents ?? $products->unique('user_id')->count() }} Mahasiswa</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="card border-0 shadow-sm" style="border-radius: 24px; background: #fff;">
        <div class="card-body p-0">
            <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="fw-bold mb-0">List Approved Products</h5>
                <p class="text-muted small mb-0">
                    @if($products->total() > 0)
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} items
                    @else
                        No items found
                    @endif
                </p>
            </div>
            
            <div class="table-responsive">
                <table id="studentProductTable" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="bg-light bg-opacity-50">
                            <th class="ps-4 py-3 text-muted small fw-bold border-0">ID</th>
                            <th class="py-3 text-muted small fw-bold border-0">PRODUCT</th>
                            <th class="py-3 text-muted small fw-bold border-0">STUDENT / OWNER</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">PRICE</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">STOCK</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">STATUS</th>
                            <th class="pe-4 py-3 text-muted small fw-bold border-0 text-end">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                        <tr style="border-bottom: 1px solid #f8f9fa !important;">
                            {{-- Product ID --}}
                            <td class="ps-4 py-4">
                                <span class="fw-bold text-muted" style="font-size: 0.85rem;">#MHS-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </td>

                            {{-- Product Detail --}}
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    @php
                                        $images = is_array($p->images) ? $p->images : json_decode($p->images, true);
                                        $imagePath = (!empty($images) && isset($images[0])) 
                                            ? asset('storage/' . $images[0]) 
                                            : 'https://ui-avatars.com/api/?name='.urlencode($p->name).'&background=000&color=fff';
                                    @endphp
                                    <div class="rounded-4 bg-light shadow-sm flex-shrink-0" style="width: 50px; height: 50px; background: url('{{ $imagePath }}') center/cover;"></div>
                                    <div>
                                        <div class="fw-bold mb-1" style="font-size: 0.9rem;">{{ $p->name }}</div>
                                        <span class="text-muted small">{{ Str::limit($p->description ?? '-', 25) }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Student Info --}}
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                        {{ strtoupper(substr($p->user->name ?? 'M', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">{{ $p->user->name ?? 'Mahasiswa' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $p->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Price --}}
                            <td class="text-center py-4">
                                <div class="fw-bold small">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                            </td>

                            {{-- Stock --}}
                            <td class="text-center py-4">
                                @php
                                    $color = $p->stock <= 0 ? 'danger' : ($p->stock < 5 ? 'warning' : 'success');
                                @endphp
                                <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-pill" style="font-size: 0.7rem;">
                                    {{ $p->stock }} items
                                </span>
                            </td>

                            {{-- Verification Badge --}}
                            <td class="text-center py-4">
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success fw-bold px-3 py-2" style="font-size: 0.65rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i> APPROVED
                                </span>
                            </td>

                            {{-- Action --}}
                            <td class="pe-4 py-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- Tombol Detail / Lihat --}}
                                    <a href="{{ route('admin.mahasiswa-produk.show', $p->id) }}" class="btn btn-white border btn-sm rounded-circle shadow-sm hover-up" title="Detail Produk">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    {{-- Tombol Hapus / Take Down --}}
                                    <form action="{{ route('admin.mahasiswa-produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada produk karya mahasiswa yang terverifikasi/diterima.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="d-flex justify-content-center py-4 border-top">
                <div class="admin-pagination">
                    {{ $products->links('pagination::bootstrap-5') }}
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

{{-- Script for Excel Export --}}
<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    var table = document.getElementById("studentProductTable");
    var wb = XLSX.utils.table_to_book(table, { sheet: "Student Products" });
    var filename = "Student_Products_Archive_" + new Date().toLocaleDateString().replace(/\//g, '-') + ".xlsx";
    XLSX.writeFile(wb, filename);
}
</script>
@endsection