@extends('layouts.user')

@section('title', 'Booking - ' . $product->name)

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
        padding-top: 40px; 
    }

    .back-link {
        display: inline-flex; align-items: center; text-decoration: none;
        color: #666; font-size: 0.85rem; font-weight: 600;
        margin-bottom: 30px; transition: 0.2s; text-transform: uppercase; letter-spacing: 1px;
    }
    .back-link:hover { color: #000; transform: translateX(-5px); }

    /* --- SLIDER STYLING (Sesuai Katalog) --- */
    .image-wrapper {
        border-radius: 4px; overflow: hidden; background-color: #f9f9f9;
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
    .product-title { font-weight: 800; font-size: 2.5rem; margin-bottom: 5px; letter-spacing: -1px; text-transform: uppercase; }
    .author-name { color: #888; font-size: 1rem; margin-bottom: 20px; display: block; letter-spacing: 1px; }
    
    .badge-status {
        font-size: 0.7rem; font-weight: 700; padding: 8px 16px;
        display: inline-block; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px;
    }
    .badge-available { background-color: #000; color: #fff; }
    .badge-unavailable { background-color: #dc3545; color: #fff; }

    .attr-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 25px;
        margin-bottom: 40px; padding: 25px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee;
    }
    .attr-item { display: flex; gap: 15px; align-items: center; }
    .attr-icon { color: #1a1a1a; font-size: 1.2rem; }
    .attr-label { font-size: 0.7rem; color: #888; text-transform: uppercase; font-weight: 700; margin-bottom: 2px; }
    .attr-value { font-size: 0.95rem; font-weight: 600; }

    .section-title { font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 20px; }
    .measurement-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 30px; }
    .measure-card { background: var(--archive-gray); padding: 15px; border-radius: 4px; display: flex; flex-direction: column; }
    .measure-label { font-size: 0.65rem; font-weight: 800; color: #888; text-transform: uppercase; margin-bottom: 4px; }
    .measure-val { font-size: 1.1rem; font-weight: 700; }
    .measure-unit { font-size: 0.6rem; color: #bbb; margin-left: 2px; }

    .section-box { background-color: var(--archive-gray); padding: 25px; border-radius: 8px; margin-bottom: 30px; }
    .info-row { font-size: 0.9rem; display: flex; justify-content: space-between; border-bottom: 1px solid #e0e0e0; padding-bottom: 8px; margin-bottom: 10px; }

    .rental-card { margin-top: 40px; background: #fff; border: 2px solid #000; padding: 30px; }
    .rental-title { font-size: 1.25rem; font-weight: 800; text-transform: uppercase; margin-bottom: 25px; }
    
    .calendar-input {
        width: 100%; padding: 15px; border: 1px solid #000; border-radius: 0; font-weight: 600;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-calendar4' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM2 2a1 1 0 0 0-1 1v1h14V3a1 1 0 0 0-1-1H2zm13 3H1v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V5z'/%3E%3C/svg%3E") no-repeat right 15px center;
        cursor: pointer;
    }

    .modal-content { border-radius: 20px !important; border: none; }
    .fw-800 { font-weight: 800; }
</style>

<div class="container pb-5 mt-5">
    <a href="{{ route('customer.catalog.index') }}" class="back-link">
        <i class="bi bi-arrow-left me-2"></i> Back to Catalogue
    </a>

    <div class="row g-5">
        {{-- LEFT COLUMN: IMAGE SLIDER --}}
        <div class="col-lg-6">
            <div class="image-wrapper shadow-sm">
                @php
                    $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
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
                                <img src="https://via.placeholder.com/600x800?text=No+Image" class="product-image" alt="No Image">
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

        {{-- RIGHT COLUMN: DETAILS (Tetap Sama) --}}
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <h1 class="product-title">{{ $product->name }}</h1>
                <span class="author-name">{{ strtoupper($product->author ?? 'Archive Collection') }}</span>

                @if($product->stock > 0)
                    <div class="badge-status badge-available">Available for Archive</div>
                @else
                    <div class="badge-status badge-unavailable">Currently Unavailable</div>
                @endif

                <p class="product-description text-secondary mb-4">{{ $product->description }}</p>

                <div class="attr-grid">
                    <div class="attr-item">
                        <i class="bi bi-calendar3 attr-icon"></i>
                        <div><div class="attr-label">Year Made</div><div class="attr-value">{{ $product->year_made ?? 'N/A' }}</div></div>
                    </div>
                    <div class="attr-item">
                        <i class="bi bi-palette attr-icon"></i>
                        <div><div class="attr-label">Color</div><div class="attr-value">{{ ucfirst($product->color ?? 'N/A') }}</div></div>
                    </div>
                    <div class="attr-item">
                        <i class="bi bi-stars attr-icon"></i>
                        <div><div class="attr-label">Occasion</div><div class="attr-value">{{ ucfirst($product->occasion ?? 'N/A') }}</div></div>
                    </div>

                    <div class="attr-item">
                        <i class="bi bi-patch-check-fill attr-icon text-success"></i>
                        <div><div class="attr-label">Kelengkapan Karya</div><div class="attr-value">{{ ucfirst($product->completeness ?? 'Standard Set') }}</div></div>
                    </div>

                </div>
                <h3 class="section-title">Measurement Details</h3>
                <div class="measurement-grid">
                    <div class="measure-card">
                        <span class="measure-label">Bust</span>
                        <div><span class="measure-val">{{ $product->measure_bust ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Waist</span>
                        <div><span class="measure-val">{{ $product->measure_waist ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Hip</span>
                        <div><span class="measure-val">{{ $product->measure_hip ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                    <div class="measure-card">
                        <span class="measure-label">Skirt Length</span>
                        <div><span class="measure-val">{{ $product->measure_length ?? '--' }}</span><span class="measure-unit">cm</span></div>
                    </div>
                </div>
    
                <div class="section-box">
                    <h3 class="section-title">Technical Details</h3>
                    <div class="info-row">
                        <span class="text-muted">Material Composition</span>
                        <span class="fw-bold">{{ $product->materials ?? 'Premium Fabric' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="text-muted">Available Stock</span>
                        <span class="fw-bold">{{ $product->stock }} Units</span>
                    </div>
                </div>

                <div class="rental-card shadow-sm">
                    <h2 class="rental-title">Archive Request</h2>
                    
                    @if($product->stock > 0)
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">Select Rental Dates (Range)</label>
                            <input type="text" id="dateRangePicker" class="calendar-input" placeholder="Pick your dates..." readonly>
                        </div>

                        {{-- PENAMBAHAN INPUT VOUCHER --}}


                        <table class="w-100 mb-4">
                            <tr>
                                <td class="py-2 text-muted small">DURATION</td>
                                <td class="py-2 text-end fw-bold" id="durationDisplay">0 Weeks</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-muted small">WEEKLY RATE</td>
                                <td class="py-2 text-end fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            </tr>
                            


                            <tr style="border-top: 2px solid #eee;">
                                <td class="pt-3 fw-bolder">ESTIMATED TOTAL</td>
                                <td class="pt-3 text-end fw-bolder fs-5" id="totalPriceDisplay">Rp 0</td>
                            </tr>
                        </table>

                        <button type="button" id="btnOpenModal" class="btn btn-dark btn-lg w-100 rounded-4 fw-bold py-3" 
                                data-bs-toggle="modal" data-bs-target="#rentNowModal" disabled>
                            RENT NOW <i class="bi bi-bag-plus ms-2"></i>
                        </button>
                    @else
                        <div class="text-center py-4 border border-dashed rounded-3 mb-3">
                            <i class="bi bi-slash-circle fs-2 text-muted mb-2 d-block"></i>
                            <p class="fw-bold text-uppercase mb-1">Stock Exhausted</p>
                            <span class="text-muted small">This archive item is currently being rented or out of stock.</span>
                        </div>
                        <button type="button" class="btn btn-secondary btn-lg w-100 rounded-4 fw-bold py-3" disabled style="opacity: 0.6;">
                            RENT UNAVAILABLE
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL & SCRIPT (Tetap Sama Seperti Sebelumnya) --}}
<div class="modal fade" id="rentNowModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> {{-- Menambahkan modal-lg agar lebih nyaman dibaca --}}
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-800 text-uppercase">Confirm Archive Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('customer.booking.store', $product->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    {{-- Hidden Inputs --}}
                    <input type="hidden" name="start_date" id="start_date_input">
                    <input type="hidden" name="end_date" id="end_date_input">
                    <input type="hidden" name="duration" id="hiddenDurationInput">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Selected Dates</label>
                                <div id="modalDateRangeText" class="fw-bold fs-5"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Occasion</label>
                                <input type="text" name="occasion" class="form-control rounded-0" placeholder="e.g. Photoshoot, Wedding" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Venue</label>
                                <input type="text" name="venue" class="form-control rounded-0" placeholder="Location name" required>
                            </div>

                            {{-- KOLOM VOUCHER DI DALAM MODAL --}}
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Voucher Code</label>
                                <div class="input-group">
                                    <input type="text" name="voucher_code" id="mainVoucherInput" class="form-control rounded-0" placeholder="Enter code (Optional)">
                                    <button class="btn btn-outline-dark rounded-0 fw-bold" type="button" id="btnApplyVoucher">APPLY</button>
                                </div>
                                <small id="voucherFeedback" class="mt-1 d-block"></small>
                            </div>

                            <div class="bg-light p-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="small fw-bold">TOTAL PRICE</span>
                                    <span id="modalPriceLabel" class="fw-bold text-dark"></span>
                                </div>
                                {{-- Row tambahan untuk menampilkan diskon jika voucher aktif --}}
                                <div id="discountRow" class="justify-content-between text-danger" style="display: none;">
                                    <span class="small fw-bold">DISCOUNT</span>
                                    <span id="discountDisplay" class="fw-bold"></span>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN SYARAT & KETENTUAN --}}
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase text-muted">Terms & Conditions</label>
                            <div class="p-3 border mb-3" style="height: 350px; overflow-y: auto; font-size: 0.75rem; background-color: #fcfcfc;">
                                <h6 class="fw-bold mb-2" style="font-size: 0.8rem; border-bottom: 1px solid #eee; padding-bottom: 5px;">Archive Responsibility & Usage</h6>
                                
                                <p class="fw-bold mb-1">1. Social Media Credit</p>
                                <p class="text-muted small">Penyewa wajib melakukan mention instagram desainer pada setiap postingan yang memperlihatkan karya busana tersebut.</p>

                                <p class="fw-bold mb-1">2. Documentation</p>
                                <p class="text-muted small">Mendokumentasikan karya busana (foto/video) selama kegiatan dan mengirimkannya ke Instagram desainer masing-masing.</p>

                                <p class="fw-bold mb-1">3. Care & Handling</p>
                                <p class="text-muted small">Dilarang mencuci sendiri atau melakukan modifikasi. Mohon memakai busana dengan hati-hati.</p>

                                <p class="fw-bold mb-1">4. Damage & Liability</p>
                                <p class="text-muted small">Penyewa bertanggung jawab penuh. Jika terdapat kerusakan, wajib membayar denda sesuai nilai restorasi.</p>

                                <hr class="my-3">

                                <h6 class="fw-bold mb-2" style="font-size: 0.8rem; border-bottom: 1px solid #eee; padding-bottom: 5px;">Rental Procedure</h6>
                                <p class="fw-bold mb-1">5. Booking & Identity</p>
                                <p class="text-muted small">Konfirmasi H-3. Wajib memberikan jaminan identitas (KTP/Paspor/KTM) saat pengambilan karya, kemudian akan dikembalikan saat barang kembali</p>

                                <p class="fw-bold mb-1">6. Return Policy</p>
                                <p class="text-muted small">Pengembalian maksimal H+3 setelah kegiatan.</p>

                                <p class="fw-bold mb-1">7. Late Return Penalty</p>
                                <p class="text-muted small">Denda Rp 5.000 per hari jika terlambat tanpa konfirmasi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="form-check small mt-2">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label text-muted" for="agreeTerms">
                            I have read and agree to the <strong>Archive Terms</strong> and take full responsibility for this item.
                        </label>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" id="btnConfirmPay" class="btn btn-dark w-100 py-3 fw-bold rounded-0" disabled>
                        CONFIRM & PROCEED TO RENTAL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- ... bagian modal dan script flatpickr ... --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Logic Flatpickr Anda tetap di sini...
    document.addEventListener('DOMContentLoaded', function() {
        const basePrice = {{ $product->price }};
        const totalPriceDisplay = document.getElementById('totalPriceDisplay');
        const durationDisplay = document.getElementById('durationDisplay');
        const btnOpenModal = document.getElementById('btnOpenModal');
        
        const startInput = document.getElementById('start_date_input');
        const endInput = document.getElementById('end_date_input');
        const hiddenDurationInput = document.getElementById('hiddenDurationInput');
        const modalDateRangeText = document.getElementById('modalDateRangeText');
        const modalPriceLabel = document.getElementById('modalPriceLabel');
        const modalFooterPrice = document.getElementById('modalFooterPrice');

        const agreeTerms = document.getElementById('agreeTerms');
        const btnConfirmPay = document.getElementById('btnConfirmPay');

        const btnApplyVoucher = document.getElementById('btnApplyVoucher');
        const mainVoucherInput = document.getElementById('mainVoucherInput');
        const voucherFeedback = document.getElementById('voucherFeedback');
        const discountRow = document.getElementById('discountRow');
        const discountDisplay = document.getElementById('discountDisplay');

        let isVoucherApplied = false;

        function updatePricing(selectedDates, dateStr) {
            if (selectedDates.length === 2) {
                const diffTime = Math.abs(selectedDates[1] - selectedDates[0]);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                const weeks = Math.ceil(diffDays / 7);
                
                const rawTotal = basePrice * weeks;
                let finalTotal = rawTotal;

                if (isVoucherApplied) {
                    finalTotal = 0;
                    if(discountRow) discountRow.style.display = "table-row";
                    if(discountDisplay) discountDisplay.innerText = "- Rp " + rawTotal.toLocaleString('id-ID');
                } else {
                    if(discountRow) discountRow.style.display = "none";
                }

                const formatted = 'Rp ' + finalTotal.toLocaleString('id-ID');

                durationDisplay.innerText = weeks + ' Week(s) (' + diffDays + ' Days)';
                totalPriceDisplay.innerText = formatted;
                btnOpenModal.disabled = false;

                if(finalTotal === 0) {
                    totalPriceDisplay.classList.add('text-success');
                } else {
                    totalPriceDisplay.classList.remove('text-success');
                }

                const start = new Date(selectedDates[0].getTime() - selectedDates[0].getTimezoneOffset() * 60000).toISOString().split('T')[0];
                const end = new Date(selectedDates[1].getTime() - selectedDates[1].getTimezoneOffset() * 60000).toISOString().split('T')[0];

                if(startInput) startInput.value = start;
                if(endInput) endInput.value = end;
                if(hiddenDurationInput) hiddenDurationInput.value = weeks;
                
                if(modalDateRangeText) modalDateRangeText.innerText = dateStr;

                // --- BAGIAN PENYEMPURNAAN ---
                // Memastikan label harga di dalam modal juga berubah jadi FREE jika voucher aktif
                if(modalPriceLabel) {
                    modalPriceLabel.innerText = (isVoucherApplied) ? "FREE (CFKUY)" : formatted;
                    if(isVoucherApplied) modalPriceLabel.classList.add('text-success');
                    else modalPriceLabel.classList.remove('text-success');
                }
                // ----------------------------

                if(modalFooterPrice) modalFooterPrice.innerText = (isVoucherApplied) ? "Rp 0" : formatted;
            } else {
                btnOpenModal.disabled = true;
            }
        }

        if(document.getElementById('dateRangePicker')) {
            const fp = flatpickr("#dateRangePicker", {
                mode: "range",
                minDate: "today",
                dateFormat: "d M Y",
                onChange: function(selectedDates, dateStr) {
                    updatePricing(selectedDates, dateStr);
                }
            });

            if(btnApplyVoucher) {
                btnApplyVoucher.addEventListener('click', function() {
                    const code = mainVoucherInput.value.trim().toUpperCase();
                    
                    if (code === "CFKUY") {
                        isVoucherApplied = true;
                        voucherFeedback.innerText = "Voucher CFKUY Applied: Free Rental!";
                        voucherFeedback.className = "mt-1 d-block text-success small fw-bold";
                        
                        // Pastikan input voucher di form tidak kosong saat dikirim ke controller
                        mainVoucherInput.value = "CFKUY"; 
                    } else {
                        isVoucherApplied = false;
                        voucherFeedback.innerText = "Invalid voucher code.";
                        voucherFeedback.className = "mt-1 d-block text-danger small";
                    }
                    
                    // Hitung ulang harga berdasarkan status voucher terbaru
                    updatePricing(fp.selectedDates, document.getElementById('dateRangePicker').value);
                });
            }
        }

        if(agreeTerms) {
            agreeTerms.addEventListener('change', function() {
                btnConfirmPay.disabled = !this.checked;
            });
        }
    });
</script>
@endsection