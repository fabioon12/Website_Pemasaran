@extends('layouts.admin')

@section('title', 'Edit Konten Bab')

@section('admin-content')
<div class="container-fluid">
    {{-- Assets Trix Editor --}}
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

    <style>
        .nav-pills .nav-link { color: var(--text-muted); background: transparent; font-size: 0.85rem; transition: 0.3s; border: 1px solid #eee; margin-right: 5px; }
        .nav-pills .nav-link.active { background-color: #000 !important; color: #fff !important; }
        .upload-box { border: 2px dashed #ddd; border-radius: 15px; cursor: pointer; transition: 0.3s; position: relative; overflow: hidden; min-height: 150px; display: flex; align-items: center; justify-content: center; flex-direction: column; }
        .upload-box:hover { border-color: #000; background: #f9f9f9; }
        .quiz-card { border: 1px solid #eee; border-radius: 20px; background: #fff; }
        .option-box { background: #fbfbfb; border-radius: 12px; padding: 15px; border: 1px solid #f0f0f0; }
        .img-preview-mini { width: 100%; max-height: 120px; object-fit: cover; border-radius: 8px; margin-top: 8px; display: block; }
        .img-preview-mini:empty { display: none; }
             trix-editor, .trix-content {
        min-height: 450px !important;
        padding: 2rem !important;
        background-color: white !important;
        color: #334155;
        line-height: 1.6;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0 0 1.5rem 1.5rem;
        outline: none !important;
    }

    /* 2. Heading & Text Styling */
    trix-editor h1, .trix-content h1 {
        font-size: 1.875rem !important;
        font-weight: 700 !important;
        margin-bottom: 1rem !important;
        color: #1e293b !important;
        display: block !important;
        clear: both;
    }

    trix-editor p, .trix-content p {
        margin-bottom: 1rem !important;
        clear: both;
    }

    /* 3. List Styling */
    trix-editor ul, .trix-content ul { 
        list-style-type: disc !important; 
        margin-left: 1.5rem !important; 
        margin-bottom: 1rem !important;
        display: block !important;
    }
    trix-editor ol, .trix-content ol { 
        list-style-type: decimal !important; 
        margin-left: 1.5rem !important; 
        margin-bottom: 1rem !important;
        display: block !important;
    }
    trix-editor li, .trix-content li { 
        display: list-item !important; 
        margin-bottom: 0.25rem !important; 
    }

    /* 4. Image Grid Styling (Dynamic 1 or 2 Grid) */
    
    /* State Default: 1 Gambar (Full Width) */
    trix-editor figure.attachment, 
    .trix-content figure.attachment {
        display: block !important;
        margin: 0 auto 20px auto !important;
        width: 100% !important;
        max-width: 100% !important;
        transition: all 0.3s ease;
    }

    /* State: Jika terdeteksi minimal ada 2 gambar (Grid 2 Kolom) */
    /* Menggunakan nth-of-type(2) agar lebih akurat mendeteksi jumlah gambar */
    trix-editor:has(figure.attachment:nth-of-type(2)) figure.attachment,
    .trix-content:has(figure.attachment:nth-of-type(2)) figure.attachment {
        display: inline-block !important;
        vertical-align: top;
        width: 49% !important; /* Lebar disesuaikan agar pas 2 kolom */
        max-width: 49% !important;
        margin: 0 0.5% 15px 0.5% !important;
    }

    /* Styling Gambar didalamnya */
    trix-editor figure.attachment img, 
    .trix-content figure.attachment img {
        width: 100% !important;
        height: auto !important;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        object-fit: cover;
    }

    /* Menghilangkan Metadata */
    trix-editor .attachment__metadata {
        display: none !important;
    }

    /* Caption Styling */
    trix-editor figcaption, .trix-content figcaption {
        text-align: center !important;
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 5px;
    }

    /* 5. Toolbar Styling */
    trix-toolbar { 
        border: 1px solid #e2e8f0 !important;
        border-bottom: none !important;
        padding: 15px 20px !important; 
        background: #f8fafc !important;
        border-top-left-radius: 1.5rem; 
        border-top-right-radius: 1.5rem;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    trix-toolbar .trix-button--active {
        background: #eff6ff !important;
        color: #2563eb !important;
    }

    /* 6. Responsif untuk HP */
    @media (max-width: 600px) {
        trix-editor figure.attachment,
        trix-editor:has(figure.attachment:nth-of-type(2)) figure.attachment {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 0 15px 0 !important;
            display: block !important;
        }
    }
    </style>

    <div class="mb-4 d-flex align-items-center justify-content-between">
        <a href="{{ route('admin.submateri.index', $materi->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <span class="badge bg-soft-dark text-dark border px-3 py-2 rounded-pill">Materi: {{ $materi->judul }}</span>
    </div>

    <form action="{{ route('admin.submateri.update', [$materi->id, $subMateri->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            {{-- Kolom Kiri --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                    <h5 class="fw-bold mb-4 text-dark">Edit Detail Konten</h5>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Judul Sub-Materi</label>
                        <input type="text" name="judul" class="form-control border-0 bg-light p-3 rounded-3" value="{{ old('judul', $subMateri->judul) }}" required>
                    </div>

                    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                        <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-text" type="button">Teks</button></li>
                        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-video" type="button">Video</button></li>
                        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-pdf" type="button">PDF</button></li>
                        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-quiz" type="button">Kuis ({{ $subMateri->quizzes->count() }})</button></li>
                    </ul>

                    <div class="tab-content">
                        {{-- Tab Teks --}}
                        <div class="tab-pane fade show active" id="pills-text">
                            <input id="trix-editor" type="hidden" name="konten" value="{{ old('konten', $subMateri->konten ?? '') }}">
                            <trix-editor input="trix-editor" class="bg-white p-3 shadow-sm" style="min-height: 350px; border-radius: 12px;"></trix-editor>
                        </div>

                        {{-- Tab Video --}}
                        <div class="tab-pane fade" id="pills-video">
                            <div class="p-4 bg-light rounded-4 border">
                                <label class="small fw-bold mb-2">YouTube URL</label>
                                <input type="url" name="video_url" class="form-control border-0 shadow-sm p-3 rounded-3" value="{{ old('video_url', $subMateri->video_url) }}" placeholder="https://youtube.com/embed/...">
                            </div>
                        </div>

                        {{-- Tab PDF --}}
                        <div class="tab-pane fade" id="pills-pdf">
                            <div class="upload-box p-4 text-center">
                                <input type="file" name="file_pdf" class="position-absolute w-100 h-100 opacity-0 top-0 start-0" accept=".pdf">
                                <i class="bi bi-file-earmark-pdf fs-1 text-muted"></i>
                                @if($subMateri->file_pdf)
                                    <p class="text-success small fw-bold mb-0">File Terpasang: {{ basename($subMateri->file_pdf) }}</p>
                                    <span class="text-muted extra-small">Klik untuk mengganti file</span>
                                @else
                                    <h6>Unggah PDF Baru</h6>
                                @endif
                            </div>
                        </div>

                        {{-- Tab Kuis --}}
                        <div class="tab-pane fade" id="pills-quiz">
                            <div id="quiz-wrapper">
                                @foreach($subMateri->quizzes as $index => $quiz)
                                <div class="quiz-card p-4 mb-4 shadow-sm border rounded-4 bg-white">
                                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                        <h6 class="fw-bold mb-0 text-dark">Pertanyaan #{{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('.quiz-card').remove()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-8">
                                            <label class="small fw-bold">Teks Pertanyaan</label>
                                            <textarea name="q_text[]" class="form-control bg-light border-0" rows="3" placeholder="Tulis pertanyaan di sini...">{{ $quiz->pertanyaan_teks }}</textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Gambar Soal (Opsional)</label>
                                            <input type="file" name="q_img[]" class="form-control form-control-sm border-0 bg-light" onchange="previewImg(this)">
                                            
                                            <!-- Simpan path gambar soal lama -->
                                            <input type="hidden" name="old_q_img[]" value="{{ $quiz->pertanyaan_gambar }}">

                                            @if($quiz->pertanyaan_gambar)
                                                <img src="{{ asset('storage/' . $quiz->pertanyaan_gambar) }}" class="img-preview-mini mt-2 border" style="max-height: 100px;">
                                            @else
                                                <img class="img-preview-mini mt-2 border d-none" style="max-height: 100px;">
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                                        <div class="col-md-6">
                                            <div class="option-box p-3 border rounded-3 bg-light">
                                                <label class="fw-bold small text-primary mb-2 text-uppercase">Pilihan {{ $opt }}</label>
                                                <input type="text" name="q_opt_{{ $opt }}[]" class="form-control form-control-sm mb-2 border-0 shadow-sm" placeholder="Teks jawaban {{ strtoupper($opt) }}..." value="{{ $quiz->{'jawaban_'.$opt.'_teks'} }}">
                                                <input type="file" name="q_opt_img_{{ $opt }}[]" class="form-control form-control-sm bg-white border-0" onchange="previewImg(this)">
                                                
                                                <!-- Simpan path gambar opsi lama -->
                                                <input type="hidden" name="old_q_opt_img_{{ $opt }}[]" value="{{ $quiz->{'jawaban_'.$opt.'_gambar'} }}">

                                                @if($quiz->{'jawaban_'.$opt.'_gambar'})
                                                    <img src="{{ asset('storage/' . $quiz->{'jawaban_'.$opt.'_gambar'}) }}" class="img-preview-mini border mt-2" style="max-height: 80px;">
                                                @else
                                                    <img class="img-preview-mini border mt-2 d-none" style="max-height: 80px;">
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-4 p-3 bg-soft-success rounded-3 border border-success border-opacity-25">
                                        <div class="row align-items-center">
                                            <div class="col-md-6">
                                                <label class="fw-bold text-success small"><i class="bi bi-check-circle-fill me-1"></i> Tentukan Kunci Jawaban</label>
                                                <select name="q_correct_ans[]" class="form-select form-select-sm border-success border-opacity-50" required>
                                                    <option value="" disabled {{ empty($quiz->kunci_jawaban) ? 'selected' : '' }}>-- Pilih Jawaban Benar --</option>
                                                    <option value="a" {{ strtolower($quiz->kunci_jawaban ?? '') == 'a' ? 'selected' : '' }}>Pilihan A</option>
                                                    <option value="b" {{ strtolower($quiz->kunci_jawaban ?? '') == 'b' ? 'selected' : '' }}>Pilihan B</option>
                                                    <option value="c" {{ strtolower($quiz->kunci_jawaban ?? '') == 'c' ? 'selected' : '' }}>Pilihan C</option>
                                                    <option value="d" {{ strtolower($quiz->kunci_jawaban ?? '') == 'd' ? 'selected' : '' }}>Pilihan D</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted italic mt-2 d-block">* Pastikan teks pilihan yang dipilih sudah terisi.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-dark btn-sm rounded-pill px-4 mt-3" onclick="addQuestion()">
                                <i class="bi bi-plus-lg me-2"></i>Tambah Pertanyaan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                    <h6 class="fw-bold mb-3">Thumbnail Sub-Materi</h6>
                    <div class="upload-box p-4 text-center">
                        <input type="file" name="thumbnail" class="position-absolute w-100 h-100 opacity-0 top-0 start-0" style="cursor: pointer" onchange="previewThumb(this)">
                        @if($subMateri->thumbnail)
                            <img id="thumb-preview" src="{{ asset('storage/' . $subMateri->thumbnail) }}" class="img-fluid rounded-3">
                            <p class="small text-muted mb-0 mt-2" id="thumb-placeholder">Klik untuk ganti gambar</p>
                        @else
                            <div id="thumb-placeholder">
                                <i class="bi bi-image text-muted fs-2"></i>
                                <p class="small text-muted mb-0">Klik untuk upload cover</p>
                            </div>
                            <img id="thumb-preview" class="img-fluid rounded-3 d-none">
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4 sticky-top" style="border-radius: 20px; top: 20px;">
                    <div class="mb-3">
                        <label class="small fw-bold">Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control border-0 bg-light p-3" value="{{ old('urutan', $subMateri->urutan) }}">
                    </div>
                    
                    <div class="mb-4">
                        <label class="small fw-bold">Estimasi Waktu (Menit)</label>
                        <input type="number" name="durasi" class="form-control border-0 bg-light p-3" value="{{ old('durasi', $subMateri->durasi) }}">
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-3 rounded-3 fw-bold shadow">
                        Update Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Logic preview dan tambah pertanyaan sama dengan halaman Create
    function previewImg(input) {
        const preview = input.nextElementSibling;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewThumb(input) {
        const preview = document.getElementById('thumb-preview');
        const placeholder = document.getElementById('thumb-placeholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { 
                preview.src = e.target.result; 
                preview.classList.remove('d-none');
                if(placeholder) placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    let questionCount = {{ $subMateri->quizzes->count() }};
    function addQuestion() {
        questionCount++;
        const wrapper = document.getElementById('quiz-wrapper');
        const html = `
            <div class="quiz-card p-4 mb-4 shadow-sm border animate__animated animate__fadeIn">
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <h6 class="fw-bold mb-0">Pertanyaan #${questionCount}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.parentElement.parentElement.remove()"><i class="bi bi-trash"></i></button>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-8"><label class="small fw-bold">Teks Pertanyaan</label><textarea name="q_text[]" class="form-control bg-light border-0" rows="3"></textarea></div>
                    <div class="col-md-4"><label class="small fw-bold">Gambar Soal</label><input type="file" name="q_img[]" class="form-control form-control-sm border-0 bg-light" onchange="previewImg(this)"><img class="img-preview-mini mt-2 border" style="display:none"></div>
                </div>
                <div class="row g-3">
                    ${['a', 'b', 'c', 'd'].map(opt => `
                        <div class="col-md-6">
                            <div class="option-box">
                                <label class="fw-bold small text-primary mb-2 text-uppercase">Pilihan ${opt}</label>
                                <input type="text" name="q_opt_${opt}[]" class="form-control form-control-sm mb-2">
                                <input type="file" name="q_opt_img_${opt}[]" class="form-control form-control-sm bg-white" onchange="previewImg(this)">
                                <img class="img-preview-mini border" style="display:none">
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>`;
        wrapper.insertAdjacentHTML('beforeend', html);
    }
    document.addEventListener("trix-attachment-add", function(event) {
        if (event.attachment.file) {
            uploadFileAttachment(event.attachment);
        }
    });

    function uploadFileAttachment(attachment) {
        var file = attachment.file || attachment.getFile();
        if (!file) return;

        var formData = new FormData();
        formData.append("image", file);

        fetch('{{ route("admin.submateri.upload-image") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Upload gagal');
            }
            return response.json();
        })
        .then(data => {
            if (data.url) {
                // Set URL permanen dari server ke Trix attachment
                attachment.setAttributes({
                    url: data.url,
                    href: data.url
                });
            }
        })
        .catch(error => {
            console.error("Upload error:", error);
            alert("Gagal mengunggah gambar ke dalam konten.");
            attachment.remove();
        });
    }
</script>
@endsection