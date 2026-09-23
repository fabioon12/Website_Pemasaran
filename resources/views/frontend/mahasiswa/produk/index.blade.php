@extends('frontend.mahasiswa.produk.layouts.app')

@section('title', 'Product Management - Sustainable Fashion Archive')

@section('content')
<div class="container-fluid px-0">
    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-5 animate__animated animate__fadeIn">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -1px;">Inventory Archive</h2>
            <p class="text-muted small mb-0">Manage your product collection and submissions for admin approval.</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('mahasiswa.produk.index') }}" method="GET" class="input-group shadow-sm rounded-pill bg-white overflow-hidden border">
                <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-0 small" placeholder="Search products..." value="{{ request('search') }}" style="font-size: 0.85rem;">
            </form>
            
            <button onclick="exportToExcel()" class="btn btn-outline-success shadow-sm px-4 rounded-pill fw-semibold small d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel"></i>
                <span class="d-none d-sm-inline">Export Excel</span>
            </button>

            <a href="{{ route('mahasiswa.produk.create') }}" class="btn btn-dark shadow px-4 rounded-pill fw-semibold small d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span class="d-none d-sm-inline">Add Product</span>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Approved (Live)</p>
                        <h4 class="fw-bold mb-0">{{ $totalApproved }} Items</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Pending Approval</p>
                        <h4 class="fw-bold mb-0">{{ $totalPending }} Items</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 20px;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-x-circle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Rejected</p>
                        <h4 class="fw-bold mb-0">{{ $totalRejected }} Items</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="card border-0 shadow-sm" style="border-radius: 24px; background: #fff;">
        <div class="card-body p-0">
            <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="fw-bold mb-0">Product List</h5>
                <p class="text-muted small mb-0">{{ $products->total() }} items</p>
            </div>
            
            <div class="table-responsive">
                <table id="productTable" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="bg-light bg-opacity-50">
                            <th class="ps-4 py-3 text-muted small fw-bold border-0">ID</th>
                            <th class="py-3 text-muted small fw-bold border-0">PRODUCT</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">STATUS</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">PRICE</th>
                            <th class="py-3 text-muted small fw-bold border-0 text-center">STOCK</th>
                            <th class="pe-4 py-3 text-muted small fw-bold border-0 text-end">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            @php
                                $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                                $firstImg = (!empty($images) && isset($images[0])) ? asset('storage/' . $images[0]) : asset('assets/images/placeholder.jpg');
                            @endphp
                            <tr>
                                <td class="ps-4 fw-semibold text-muted small">#{{ $product->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $firstImg }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" width="48" height="48">
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $product->name }}</h6>
                                            <span class="text-muted small">{{ $product->author ?? 'No Author' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($product->status == 'approved')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">Approved</span>
                                    @elseif($product->status == 'pending')
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-semibold">Pending</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-semibold">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center fw-semibold">{{ $product->stock }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('mahasiswa.produk.edit', $product->id) }}" class="btn btn-sm btn-light border rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 32px;" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light text-danger border rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 32px;" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                    {{-- Delete Modal --}}
                                    <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0 p-3">
                                                <div class="modal-body text-center">
                                                    <i class="bi bi-exclamation-circle text-danger display-4 mb-3 d-block"></i>
                                                    <h5 class="fw-bold mb-2">Delete Product?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete "<strong>{{ $product->name }}</strong>"? This action cannot be undone.</p>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                                        <form action="{{ route('mahasiswa.produk.destroy', $product->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger rounded-pill px-4">Delete</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam display-6 d-block mb-2"></i>
                                    No products found. Start by adding a new product!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="d-flex justify-content-center py-4 border-top">
                <div class="admin-pagination">
                    {{ $products->links() }}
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
    var table = document.getElementById("productTable");
    var wb = XLSX.utils.table_to_book(table, { sheet: "Inventory List" });
    var filename = "Inventory_Archive_" + new Date().toLocaleDateString().replace(/\//g, '-') + ".xlsx";
    XLSX.writeFile(wb, filename);
}
</script>
@endsection