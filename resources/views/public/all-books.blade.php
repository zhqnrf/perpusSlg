@extends('layouts.admin')
@section('title','Semua Buku & Dokumen - Perpustakaan RSUD Simpang Lima Gumul')

@section('content')
@php
    use Illuminate\Support\Str;

    // Biar gampang dipakai ulang di pagination (kecuali page)
    $queryParams = request()->except('page');
@endphp

<style>
    .filter-pill-label{
        font-size:.8rem;
        text-transform:uppercase;
        letter-spacing:.08em;
        color:#6b7280;
        font-weight:600;
    }
    .filter-card{
        border-radius:1rem;
        background:linear-gradient(135deg,#e0f2f1,#ffffff);
        border:1px solid rgba(15,106,180,0.22);
        box-shadow:0 8px 20px rgba(15,23,42,0.08);
    }
    .manual-pagination .page-link{
        border-radius:999px !important;
    }
    .manual-pagination .active > .page-link{
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        border-color:transparent;
        color:#fff;
        box-shadow:0 6px 14px rgba(15,106,180,0.4);
    }
</style>

<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bolder mb-1" style="color:#0f6ab4;">
            <i class="bi bi-collection me-2"></i> Semua Buku & Dokumen
        </h2>
        <small class="text-muted">
            Total {{ $total }} dokumen terdaftar di perpustakaan digital.
        </small>
    </div>

    <a href="{{ route('landing') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda Perpustakaan
    </a>
</div>

{{-- Filter & Search --}}
<div class="filter-card p-3 p-md-4 mb-4">
    <form action="{{ route('public.books.all') }}" method="GET" class="row g-2 g-md-3 align-items-end">
        {{-- Search --}}
        <div class="col-md-5">
            <label class="filter-pill-label mb-1">
                <i class="bi bi-search"></i> Pencarian
            </label>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari judul, penulis, atau deskripsi..."
                   value="{{ $search }}"
                   style="border-radius:999px;border:1px solid rgba(15,106,180,0.35);">
        </div>

        {{-- Tahun Terbit --}}
        <div class="col-md-3">
            <label class="filter-pill-label mb-1">
                <i class="bi bi-calendar2-event"></i> Tahun Terbit
            </label>
            <select name="tahun" class="form-select" style="border-radius:999px;">
                <option value="">Semua Tahun</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" {{ (string)$selectedYear === (string)$year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Dokumen --}}
        <div class="col-md-3">
            <label class="filter-pill-label mb-1">
                <i class="bi bi-folder2"></i> Jenis Dokumen
            </label>
            <select name="jenis" class="form-select" style="border-radius:999px;">
                <option value="">Semua Jenis</option>
                @foreach($jenisList as $j)
                    <option value="{{ $j->id }}" {{ (string)$selectedJenis === (string)$j->id ? 'selected' : '' }}>
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol --}}
        <div class="col-md-1 d-grid">
            <button type="submit"
                    class="btn"
                    style="border-radius:999px;
                           background:linear-gradient(135deg,#0f6ab4,#16a34a);
                           color:#fff;">
                <i class="bi bi-filter"></i>
            </button>
        </div>

        <div class="col-12 mt-1">
            @if($search || $selectedYear || $selectedJenis)
                <small class="text-muted">
                    Filter aktif:
                    @if($search)
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-search"></i> "{{ $search }}"
                        </span>
                    @endif
                    @if($selectedYear)
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-calendar2-event"></i> {{ $selectedYear }}
                        </span>
                    @endif
                    @if($selectedJenis)
                        @php
                            $jenisNama = optional(
                                $jenisList->firstWhere('id',$selectedJenis)
                            )->nama_jenis;
                        @endphp
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-folder2"></i> {{ $jenisNama ?? 'Jenis dipilih' }}
                        </span>
                    @endif

                    <a href="{{ route('public.books.all') }}" class="ms-2 small text-decoration-none">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </small>
            @else
                <small class="text-muted">
                    Gunakan kolom di atas untuk menyaring koleksi berdasarkan kata kunci, tahun, dan jenis dokumen.
                </small>
            @endif
        </div>
    </form>
</div>

{{-- List Buku --}}
@if($books->isEmpty())
    <div class="card card-vibrant p-5 text-center text-muted">
        <i class="bi bi-folder2-open display-4 mb-3" style="color:#cbd5f5;"></i>
        <p class="lead mb-1">
            Tidak ada dokumen yang sesuai dengan filter saat ini.
        </p>
        <a href="{{ route('public.books.all') }}" class="btn btn-outline-primary mt-3">
            <i class="bi bi-arrow-counterclockwise"></i> Reset filter
        </a>
    </div>
@else
    <div class="row g-4 mb-4">
        @foreach($books as $book)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card card-vibrant h-100 p-3 shadow-sm border-top border-3"
                     style="border-color: var(--rsud-blue, #0f6ab4) !important;">
                    <div class="card-body d-flex flex-column p-2">
                        <h5 class="card-title mb-1 fw-bold text-dark">
                            {{ $book->nama_dokumen ?? $book->name ?? 'Tanpa Judul' }}
                        </h5>

                        <small class="mb-1 text-muted">
                            @if($book->penulis)
                                <i class="bi bi-pen"></i> {{ $book->penulis }}
                            @else
                                <span class="text-muted small fst-italic">Penulis tidak tercantum</span>
                            @endif
                        </small>

                        <small class="mb-2 fst-italic"
                               style="color: var(--rsud-green, #16a34a);">
                            {{ optional($book->jenisRelasi)->nama_jenis ?? $book->type ?? 'Umum' }}
                            @if($book->tahun_terbit)
                                • {{ $book->tahun_terbit }}
                            @endif
                        </small>

                        <p class="card-text small flex-grow-1 text-secondary">
                            {{ Str::limit($book->deskripsi ?? $book->description ?? '-', 90) }}
                        </p>

                        <small class="text-muted mb-2">
                            <i class="bi bi-calendar3"></i>
                            {{ optional($book->tgl_upd)->format('d/m/Y') ?? '-' }}
                        </small>

                        <div class="mt-2">
                            <a href="{{ route('public.dokumen.show',$book) }}"
                               class="btn btn-sm w-100"
                               style="background: linear-gradient(135deg,
                                          var(--rsud-blue, #0f6ab4),
                                          var(--rsud-green, #16a34a));
                                      color:white; border-radius: 999px;">
                                <i class="bi bi-book"></i> Baca Dokumen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination Manual --}}
    @if($totalPages > 1)
        <nav aria-label="Navigasi halaman dokumen">
            <ul class="pagination justify-content-center manual-pagination">
                {{-- Previous --}}
                @php
                    $prevPage = max(1, $currentPage - 1);
                    $nextPage = min($totalPages, $currentPage + 1);
                @endphp

                <li class="page-item {{ $currentPage == 1 ? 'disabled' : '' }}">
                    <a class="page-link"
                       href="{{ $currentPage == 1 ? '#' : route('public.books.all', array_merge($queryParams,['page'=>$prevPage])) }}">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>

                {{-- Nomor halaman --}}
                @for($i = 1; $i <= $totalPages; $i++)
                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                        <a class="page-link"
                           href="{{ route('public.books.all', array_merge($queryParams,['page'=>$i])) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                {{-- Next --}}
                <li class="page-item {{ $currentPage == $totalPages ? 'disabled' : '' }}">
                    <a class="page-link"
                       href="{{ $currentPage == $totalPages ? '#' : route('public.books.all', array_merge($queryParams,['page'=>$nextPage])) }}">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    @endif
@endif
@endsection
