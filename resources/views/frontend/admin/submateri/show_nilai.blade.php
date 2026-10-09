@extends('layouts.admin')

@section('title', 'Hasil Kuis - ' . $subMateri->judul)

@section('admin-content')
<div class="container-fluid px-lg-4 py-4">
    {{-- Header & Navigasi --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.submateri.index', $materi_id) }}" 
               class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" 
               style="width: 40px; height: 40px; border: 1px solid #e2e8f0;">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-1">Hasil Kuis Mahasiswa</h4>
                <p class="text-muted small mb-0">Sub Materi: <strong>{{ $subMateri->judul }}</strong></p>
            </div>
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Total Mengerjakan</span>
                        <h4 class="fw-bold mb-0">{{ $subMateri->quizResults->count() }} Siswa</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-graph-up-arrow fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Rata-Rata Nilai</span>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($subMateri->quizResults->avg('score') ?? 0, 1) }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-journal-check fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small">Total Soal Kuis</span>
                        <h4 class="fw-bold mb-0">{{ $subMateri->quizzes->count() }} Soal</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Hasil Kuis --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th class="text-center">Benar</th>
                            <th class="text-center">Salah</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Tanggal Dikerjakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subMateri->quizResults as $index => $result)
                            <tr>
                                <td class="ps-3 fw-bold text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $result->user->name ?? 'Mahasiswa Dihapus' }}
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    {{ $result->user->email ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>{{ $result->total_correct }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                        <i class="bi bi-x-circle me-1"></i>{{ $result->total_wrong }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="fs-6 fw-bold {{ $result->score >= 70 ? 'text-success' : 'text-danger' }}">
                                        {{ $result->score }}
                                    </span>
                                </td>
                                <td class="text-center text-muted small">
                                    {{ $result->created_at ? $result->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                    Belum ada mahasiswa yang mengerjakan kuis ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection