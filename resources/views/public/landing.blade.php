@extends('layouts.admin')
@section('title','Perpustakaan RSUD Simpang Lima Gumul')

@section('content')
@php
    use Illuminate\Support\Str;

    $totalDokumen   = $books->total();
    $totalJenis     = isset($jenis) ? $jenis->count() : 0;
    $totalTerbaru   = isset($latestBooks) ? $latestBooks->count() : 0;
@endphp

<style>
    /* Strip carousel buku terbaru */
    
    .book-strip {
        display:flex;
        gap:16px;
        overflow-x:auto;
        padding:6px 4px 10px;
        scroll-snap-type:x mandatory;
        scroll-behavior:smooth;
        -webkit-overflow-scrolling:touch;
    }
    .book-strip::-webkit-scrollbar{
        height:8px;
    }
    .book-strip::-webkit-scrollbar-thumb{
        background:linear-gradient(90deg,#0f6ab4,#16a34a);
        border-radius:999px;
    }
    .book-strip-item{
        flex:0 0 auto;
        width:clamp(230px, 26vw, 280px);
        scroll-snap-align:start;
    }

    .btn-circle-scroll{
        width:40px;height:40px;
        border-radius:999px;
        border:0;
        cursor:pointer;
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        color:#fff;
        box-shadow:0 8px 20px rgba(15,106,180,.35);
        display:flex;align-items:center;justify-content:center;
    }

    .btn-circle-scroll[disabled]{
        opacity:.35;
        cursor:not-allowed;
        box-shadow:none;
    }

    /* Section pemisah halus */
    .section-divider{
        margin:2.5rem 0 1.5rem;
        padding-top:1.5rem;
        border-top:1px solid rgba(148,163,184,0.35);
    }

    /* Statistik */
    .stat-card{
        border-radius:1rem;
        background:radial-gradient(circle at top left,#e0f2fe,#ecfdf5);
        border:1px solid rgba(148,163,184,0.45);
        box-shadow:0 10px 25px rgba(15,23,42,0.12);
        padding:1.4rem 1.6rem;
        display:flex;
        flex-direction:column;
        gap:.15rem;
    }
    .stat-label{
        font-size:.8rem;
        text-transform:uppercase;
        letter-spacing:.08em;
        color:#64748b;
        font-weight:600;
    }
    .stat-value{
        font-size:1.6rem;
        font-weight:800;
        color:#0f172a;
    }
    .stat-sub{
        font-size:.8rem;
        color:#6b7280;
    }

    /* Jenis dokumen chips */
    .jenis-chip{
        display:inline-flex;
        align-items:center;
        gap:.35rem;
        padding:.45rem .9rem;
        border-radius:999px;
        font-size:.8rem;
        background:rgba(15,106,180,0.06);
        border:1px solid rgba(148,163,184,0.7);
        color:#0f172a;
        margin:.25rem;
        white-space:nowrap;
    }
    .jenis-chip i{
        font-size:.85rem;
        color:#0f6ab4;
    }

    .jenis-card{
        border-radius:1rem;
        background:#ffffff;
        border:1px dashed rgba(148,163,184,0.7);
        padding:1.2rem 1.4rem;
    }

    /* Step panduan */
    .steps-list{
        list-style:none;
        padding:0;
        margin:0;
    }
    .steps-list li{
        display:flex;
        gap:.8rem;
        margin-bottom:.85rem;
        align-items:flex-start;
    }
    .step-badge{
        width:26px;height:26px;
        border-radius:999px;
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        color:#fff;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:.8rem;
        font-weight:700;
        box-shadow:0 4px 12px rgba(15,106,180,0.55);
        flex-shrink:0;
    }
    .step-text-title{
        font-size:.9rem;
        font-weight:600;
        color:#0f172a;
    }
    .step-text-sub{
        font-size:.8rem;
        color:#6b7280;
    }

    /* FOOTER – disesuaikan gaya web perpustakaan (soft, biru-hijau) */
       /* FOOTER – glassy, nyatu sama tema biru-hijau */
    .lib-footer{
        margin-top:3rem;
        padding:2.5rem 0 1.5rem;
        background:linear-gradient(180deg,#f1f5f9,#e0f2f1);
        border-top:1px solid rgba(148,163,184,0.35);
    }
    .lib-footer-card{
        border-radius:18px;
        background:rgba(255,255,255,0.9);
        border:1px solid rgba(148,163,184,0.55);
        box-shadow:0 14px 35px rgba(15,23,42,0.18);
        padding:1.8rem 1.6rem;
        backdrop-filter:blur(12px);
    }
    .lib-footer p{
        margin-bottom:.25rem;
        font-size:.85rem;
    }
    .lib-footer a{
        color:#0f6ab4;
        text-decoration:none;
        font-size:.85rem;
    }
    .lib-footer a:hover{
        text-decoration:underline;
    }
    .lib-footer .footer-links ul{
        list-style:none;
        padding:0;
        margin:0;
    }
    .lib-footer .footer-links ul li{
        margin-bottom:.35rem;
    }
    .lib-footer .social-links a{
        width:32px;
        height:32px;
        border-radius:999px;
        border:1px solid rgba(148,163,184,0.9);
        display:inline-flex;
        align-items:center;
        justify-content:center;
        margin-right:.4rem;
        font-size:1rem;
        background:#ffffff;
        transition:all .2s ease;
        color:#0f172a;
    }
    .lib-footer .social-links a:hover{
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        color:#ffffff;
        border-color:transparent;
        transform:translateY(-1px);
    }
    .lib-footer .copyright{
        border-top:1px solid rgba(209,213,219,0.9);
        padding-top:1rem;
        padding-bottom:1.2rem;
        font-size:.8rem;
        color:#6b7280;
        margin-top:1.5rem;
    }


    /* CHAT BOT Si Per */
    .siper-chat-toggle{
        position:fixed;
        right:20px;
        bottom:20px;
        z-index:1050;
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        color:#fff;
        border-radius:999px;
        padding:8px 14px;
        display:flex;
        align-items:center;
        gap:8px;
        box-shadow:0 10px 25px rgba(15,23,42,0.35);
        cursor:pointer;
        font-size:.85rem;
        font-weight:600;
    }
    .siper-chat-panel{
        position:fixed;
        right:20px;
        bottom:80px;
        width:320px;
        max-height:420px;
        background:#ffffff;
        border-radius:1rem;
        box-shadow:0 18px 45px rgba(15,23,42,0.45);
        border:1px solid rgba(148,163,184,0.6);
        display:none;
        flex-direction:column;
        z-index:1050;
    }
    .siper-chat-panel.show{
        display:flex;
    }
    .siper-chat-header{
        padding:.6rem .9rem;
        border-bottom:1px solid rgba(226,232,240,0.9);
        display:flex;
        align-items:center;
        justify-content:space-between;
    }
    .siper-chat-title{
        font-size:.9rem;
        font-weight:700;
        color:#0f172a;
    }
    .siper-chat-body{
        padding:.6rem .8rem;
        overflow-y:auto;
        flex:1;
        background:radial-gradient(circle at top,#eff6ff,#f9fafb);
    }
    .siper-msg{
        padding:.4rem .7rem;
        border-radius:.8rem;
        margin-bottom:.4rem;
        font-size:.8rem;
        max-width:85%;
        word-break:break-word;
    }
    .siper-user{
        margin-left:auto;
        background:linear-gradient(135deg,#0f6ab4,#16a34a);
        color:#fff;
        border-bottom-right-radius:.2rem;
    }
    .siper-bot{
        margin-right:auto;
        background:#ffffff;
        border:1px solid rgba(209,213,219,0.9);
        color:#111827;
        border-bottom-left-radius:.2rem;
    }
    .siper-chat-input{
        padding:.5rem .6rem .6rem;
        border-top:1px solid rgba(226,232,240,0.9);
        background:#f9fafb;
    }
    .siper-chat-input .form-control{
        font-size:.8rem;
        border-radius:999px;
    }
    .siper-chat-input button{
        border-radius:999px;
        font-size:.8rem;
        padding:.35rem .9rem;
    }
    @media (max-width:576px){
        .siper-chat-panel{
            right:10px;
            left:10px;
            width:auto;
        }
        .siper-chat-toggle{
            right:10px;
            bottom:15px;
        }
    }

    @media (max-width:768px){
        .stat-card{
            margin-bottom:1rem;
        }
    }
</style>

{{-- 1. Jumbotron / Header Area --}}
<div class="card card-vibrant p-4 p-md-5 mb-5 text-center"
     style="background: linear-gradient(135deg, #e0f2f1 0%, #f0f7fa 40%, #ffffff 100%);
            border-left: 8px solid var(--rsud-blue, #0f6ab4);">
    <div class="row align-items-center">
        <div class="col-md-7 text-start">
            <h1 class="display-4 fw-bolder mb-3"
                style="background: -webkit-linear-gradient(45deg,
                        var(--rsud-blue, #0f6ab4),
                        var(--rsud-green, #16a34a));
                       -webkit-background-clip: text;
                       color: transparent;">
                Pusat Referensi Klinis &amp; Ilmiah
            </h1>

            <p class="lead mb-4 text-secondary">
                Selamat datang di Perpustakaan Digital RSUD Simpang Lima Gumul.
                Akses cepat dan mudah ke sumber pengetahuan kesehatan terbaik.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <a href="#koleksi"
                   class="btn btn-lg px-5 shadow-sm"
                   style="background: linear-gradient(135deg,
                              var(--rsud-green, #16a34a),
                              var(--rsud-blue, #0f6ab4));
                          color:white; border-radius: 999px;">
                    <i class="bi bi-grid"></i> Lihat Koleksi
                </a>

                {{-- 🔹 Tombol Semua Buku & Dokumen --}}
                <a href="{{ route('public.books.all') }}"
                   class="btn btn-lg px-4"
                   style="border-radius:999px;
                          border:1px solid rgba(15,106,180,0.35);
                          background:#ffffff;
                          color:var(--rsud-blue,#0f6ab4);">
                    <i class="bi bi-collection"></i> Semua Buku & Dokumen
                </a>
            </div>
        </div>

        <div class="col-md-5 d-none d-md-block text-end">
            <i class="bi bi-hospital"
               style="color: var(--rsud-blue, #0f6ab4);
                      font-size: 7rem;
                      filter: drop-shadow(0 5px 10px rgba(0,0,0,0.12));">
            </i>
        </div>
    </div>
</div>

{{-- 2. Layanan Utama --}}
<div class="text-center mb-4 pt-3">
    <h2 class="fw-bolder mb-4" style="color:var(--rsud-blue, #0f6ab4);">
        Layanan Utama
    </h2>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card card-vibrant p-4 h-100 border-top border-4"
                 style="border-color: var(--rsud-green, #16a34a) !important;">
                <i class="bi bi-journal-medical display-5 mb-3"
                   style="color: var(--rsud-green, #16a34a);"></i>
                <h5 class="fw-bold text-dark">E-Jurnal Klinis</h5>
                <p class="small text-muted mb-0">
                    Akses referensi medis terbaru untuk tenaga kesehatan.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-vibrant p-4 h-100 border-top border-4"
                 style="border-color: #22c55e !important;">
                <i class="bi bi-clock display-5 mb-3" style="color: #22c55e;"></i>
                <h5 class="fw-bold text-dark">Pembaruan Rutin</h5>
                <p class="small text-muted mb-0">
                    Koleksi diperbarui sesuai perkembangan ilmu kesehatan.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-vibrant p-4 h-100 border-top border-4"
                 style="border-color: var(--rsud-blue, #0f6ab4) !important;">
                <i class="bi bi-tablet-landscape display-5 mb-3"
                   style="color: var(--rsud-blue, #0f6ab4);"></i>
                <h5 class="fw-bold text-dark">Mobile Friendly</h5>
                <p class="small text-muted mb-0">
                    Tampilan responsif, nyaman di tablet dan ponsel.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- 2.2 Statistik Koleksi --}}
<div class="section-divider">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-label"><i class="bi bi-book me-1"></i> Total Dokumen</span>
                <span class="stat-value">{{ $totalDokumen }}</span>
                <span class="stat-sub">Seluruh koleksi yang terdaftar di perpustakaan digital.</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-label"><i class="bi bi-folder2-open me-1"></i> Jenis Dokumen</span>
                <span class="stat-value">{{ $totalJenis }}</span>
                <span class="stat-sub">Kategori seperti panduan klinis, regulasi, SOP, dan lainnya.</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-label"><i class="bi bi-stars me-1"></i> Terbaru Ditambahkan</span>
                <span class="stat-value">{{ $totalTerbaru }}</span>
                <span class="stat-sub">Dokumen yang baru diunggah dalam daftar rekomendasi.</span>
            </div>
        </div>
    </div>
</div>

{{-- 2.3 Jelajahi berdasarkan Jenis Dokumen --}}
@if(isset($jenis) && $jenis->count())
<div class="section-divider">
    <div class="row g-3 align-items-center">
        <div class="col-md-4">
            <div class="jenis-card h-100">
                <h5 class="fw-bold mb-2" style="color:#0f6ab4;">
                    <i class="bi bi-folder-symlink me-1"></i> Jelajahi berdasarkan Jenis
                </h5>
                <p class="small text-muted mb-0">
                    Gunakan jenis dokumen untuk mempersempit pencarian, misalnya:
                    <span class="fw-semibold">Panduan Klinis, SOP, Standar Akreditasi, Formulir</span>, dan lain-lain.
                </p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex flex-wrap">
                @foreach($jenis as $j)
                    <span class="jenis-chip">
                        <i class="bi bi-folder"></i>
                        {{ $j->nama_jenis }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- 2.5 Search Global --}}
<div class="mb-5 section-divider">
    <div class="card card-vibrant p-3 p-md-4"
         style="background:linear-gradient(135deg,#e0f2f1,#ffffff);">
        <h5 class="fw-bold mb-3" style="color:var(--rsud-blue, #0f6ab4);">
            <i class="bi bi-search me-2"></i> Cari Dokumen
        </h5>
        <form action="{{ route('landing') }}" method="GET"
              class="row g-2 align-items-center">
            <div class="col-md-9">
                <input type="text"
                       name="search"
                       class="form-control form-control-lg"
                       placeholder="Masukkan judul atau deskripsi dokumen..."
                       value="{{ request('search') }}"
                       style="border-radius: 999px;
                              border:1px solid rgba(15,106,180,0.3);">
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit"
                        class="btn btn-lg"
                        style="border-radius:999px;
                               background:linear-gradient(135deg,#0f6ab4,#16a34a);
                               color:white;">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>

        @if(request('search'))
            <div class="mt-2">
                <small class="text-muted">
                    Menampilkan hasil pencarian untuk:
                    <strong>"{{ request('search') }}"</strong>
                </small>
                <a href="{{ route('landing') }}"
                   class="text-decoration-none small ms-2">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            </div>
        @endif
    </div>
</div>

{{-- 2.6 Panduan Penggunaan --}}
<div class="section-divider">
    <div class="card card-vibrant p-4"
         style="background:linear-gradient(135deg,#eef2ff,#ecfdf5); border-radius:1.2rem;">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <h4 class="fw-bolder mb-2" style="color:#0f6ab4;">
                    <i class="bi bi-info-circle me-1"></i> Panduan Singkat Penggunaan
                </h4>
                <p class="small text-muted mb-3">
                    Beberapa langkah sederhana untuk memaksimalkan pemanfaatan perpustakaan digital.
                </p>
                <ul class="steps-list">
                    <li>
                        <div class="step-badge">1</div>
                        <div>
                            <div class="step-text-title">Cari dokumen sesuai kebutuhan</div>
                            <div class="step-text-sub">Gunakan kotak pencarian atau filter jenis di halaman lain untuk menemukan referensi spesifik.</div>
                        </div>
                    </li>
                    <li>
                        <div class="step-badge">2</div>
                        <div>
                            <div class="step-text-title">Buka dokumen dalam mode baca</div>
                            <div class="step-text-sub">Dokumen akan ditampilkan dalam viewer PDF interaktif yang nyaman dibaca.</div>
                        </div>
                    </li>
                    <li>
                        <div class="step-badge">3</div>
                        <div>
                            <div class="step-text-title">Gunakan sebagai rujukan klinis</div>
                            <div class="step-text-sub">Pastikan selalu merujuk pada versi terbaru dokumen untuk praktik klinis dan manajerial.</div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-md-6 text-center">
                <i class="bi bi-journal-richtext"
                   style="font-size:5rem;color:#0f6ab4;
                          filter:drop-shadow(0 10px 20px rgba(15,23,42,0.25));"></i>
                <p class="small text-muted mt-3 mb-0">
                    Untuk pertanyaan terkait isi dokumen, hubungi unit penanggung jawab.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- 3. Carousel Buku Terbaru --}}
@if(!$latestBooks->isEmpty())
<div class="section-divider mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="fw-bolder mb-0" style="color:#16a34a;">
            <i class="bi bi-stars me-2"></i> Buku Terbaru
        </h4>
        <div class="d-flex gap-2">
            <button type="button" class="btn-circle-scroll" id="btnLatestPrev">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="btn-circle-scroll" id="btnLatestNext">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>

    <div class="position-relative">
        {{-- edge fade kiri-kanan --}}
        <div style="pointer-events:none;position:absolute;inset:0 auto 0 0;width:40px;
                    background:linear-gradient(90deg,#ffffff,rgba(255,255,255,0));z-index:1;"></div>
        <div style="pointer-events:none;position:absolute;inset:0 0 0 auto;width:40px;
                    background:linear-gradient(270deg,#ffffff,rgba(255,255,255,0));z-index:1;"></div>

        <div id="latestStrip" class="book-strip">
            @foreach($latestBooks as $lb)
                <div class="book-strip-item">
                    <div class="card h-100 shadow-sm border-0"
                         style="border-radius:16px;
                                background:linear-gradient(180deg,#ffffff,#e0f2f1);">
                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2"
                                     style="width:32px;height:32px;border-radius:8px;
                                            background:linear-gradient(135deg,#0f6ab4,#16a34a);
                                            display:flex;align-items:center;justify-content:center;
                                            color:white;">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small text-muted">Terbaru</div>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-1 text-dark">
                                {{ $lb->nama_dokumen ?? 'Tanpa Judul' }}
                            </h6>
                            <small class="fst-italic mb-2"
                                   style="color:var(--rsud-green,#16a34a);">
                                {{ optional($lb->jenisRelasi)->nama_jenis ?? 'Umum' }}
                            </small>
                            <p class="small text-secondary flex-grow-1 mb-2">
                                {{ Str::limit($lb->deskripsi ?? '-', 80) }}
                            </p>
                            <small class="text-muted mb-2">
                                <i class="bi bi-calendar3"></i>
                                {{ optional($lb->tgl_upd)->format('d/m/Y') ?? '-' }}
                            </small>

                            <a href="{{ route('public.dokumen.show',$lb) }}"
                               class="btn btn-sm mt-1"
                               style="border-radius:999px;
                                      background:linear-gradient(135deg,#0f6ab4,#16a34a);
                                      color:white;">
                                <i class="bi bi-book"></i> Baca
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- 4. Koleksi Utama + Pagination --}}
<div class="d-flex justify-content-between align-items-center mb-3 pt-3 border-bottom border-light"
     id="koleksi">
    <div>
        <h3 class="fw-bolder mb-1" style="color:#0f6ab4;">
            <i class="bi bi-collection me-2"></i>
            @if(request('search'))
                Hasil Pencarian
            @else
                Semua Koleksi
            @endif
        </h3>
        @if($books->total())
            <small class="text-muted">
                Total {{ $books->total() }} dokumen
            </small>
        @endif
    </div>

    {{-- 🔹 Tombol ke halaman Semua Buku & Dokumen --}}
    <div class="d-none d-md-block">
        <a href="{{ route('public.books.all') }}"
           class="btn btn-outline-primary btn-sm"
           style="border-radius:999px;">
            <i class="bi bi-list-ul"></i> Lihat Semua Buku & Dokumen
        </a>
    </div>
</div>

@if($books->isEmpty())
    <div class="card card-vibrant p-5 text-center text-muted">
        <i class="bi bi-folder2-open display-4 mb-3" style="color: #cbd5f5;"></i>
        @if(request('search'))
            <p class="lead mb-1">
                Tidak ada dokumen yang cocok dengan kata kunci:
                <strong>"{{ request('search') }}"</strong>
            </p>
            <a href="{{ route('landing') }}" class="btn btn-outline-primary mt-3">
                <i class="bi bi-arrow-counterclockwise"></i> Kembali ke semua koleksi
            </a>
        @else
            <p class="lead mb-0">Belum ada buku dalam koleksi yang dapat ditampilkan.</p>
        @endif
    </div>
@else
    <div class="row g-4 mb-3">
        @foreach($books as $book)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card card-vibrant h-100 p-3 shadow-sm border-top border-3"
                     style="border-color: var(--rsud-blue, #0f6ab4) !important;">
                    <div class="card-body d-flex flex-column p-2">
                        <h5 class="card-title mb-1 fw-bold text-dark">
                            {{ $book->nama_dokumen ?? $book->name ?? 'Tanpa Judul' }}
                        </h5>

                        <small class="mb-2 fst-italic"
                               style="color: var(--rsud-green, #16a34a);">
                            {{ optional($book->jenisRelasi)->nama_jenis ?? $book->type ?? 'Umum' }}
                        </small>

                        <p class="card-text small flex-grow-1 text-secondary">
                            {{ Str::limit($book->deskripsi ?? $book->description ?? '-', 80) }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('public.dokumen.show',$book) }}"
                               class="btn btn-sm w-100"
                               style="background: linear-gradient(135deg,
                                          var(--rsud-blue, #0f6ab4),
                                          var(--rsud-green, #16a34a));
                                      color:white; border-radius: 999px;">
                                <i class="bi bi-book"></i> Baca Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $books->links() }}
    </div>
@endif

{{-- CHAT BOT – Si Per --}}
<div id="siper-chat-toggle" class="siper-chat-toggle">
    <i class="bi bi-chat-dots-fill"></i>
    <span>Si Per</span>
</div>

<div id="siper-chat-panel" class="siper-chat-panel">
    <div class="siper-chat-header">
        <div>
            <div class="siper-chat-title">Si Per · Chat Bot</div>
            <div class="small text-muted" style="font-size:.7rem;">
                Tanya judul, penulis, tahun terbit, atau sinopsis buku.
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-light border-0 p-1" id="siper-chat-close">
            <i class="bi bi-x-lg" style="font-size:.75rem;"></i>
        </button>
    </div>
    <div class="siper-chat-body" id="siper-chat-messages">
        <div class="siper-msg siper-bot">
            Halo, saya <strong>Si Per</strong> 🤖<br>
            Contoh pertanyaan:<br>
            • "Dokter Anna nulis buku apa aja"<br>
            • "Buku ABC terbit tahun berapa"<br>
            • "Gimana sinopsis buku DCS"
        </div>
    </div>
    <form class="siper-chat-input" id="siper-chat-form">
        <div class="input-group input-group-sm">
            <input type="text" class="form-control" id="siper-chat-input"
                   placeholder="Ketik pertanyaan kamu di sini...">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-send"></i>
            </button>
        </div>
    </form>
</div>

<footer class="lib-footer">
    <div class="container">
        <div class="lib-footer-card">
            <div class="row gy-4 align-items-start">
                <div class="col-lg-5 col-md-6">
                    <div class="d-flex align-items-center mb-2">
                        <img style="max-height:32px;"
                             src="https://rsudslg.kedirikab.go.id/asset_compro/img/logo/Logo.png"
                             alt="Logo RSUD SLG">
                        <div class="ms-2">
                            <div class="fw-bold" style="color:var(--rsud-blue,#0f6ab4);">
                                Perpustakaan Digital
                            </div>
                            <div class="small text-muted">
                                RSUD Simpang Lima Gumul
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-1">
                        Portal referensi klinis & ilmiah untuk mendukung layanan kesehatan yang bermutu.
                    </p>
                    <p>Jalan Galuh Candrakirana, Tugurejo, Kec. Ngasem</p>
                    <p>Kabupaten Kediri, Jawa Timur 64182</p>
                    <p class="mt-2"><strong>Phone:</strong> <span> (0354) 2891400</span></p>
                    <p><strong>Email:</strong> <span> rsudslg@kedirikab.go.id</span></p>
                </div>

                <div class="col-lg-3 col-md-3 footer-links">
                    <h6 class="fw-bold mb-2" style="color:var(--rsud-blue,#0f6ab4);">Navigasi</h6>
                    <ul>
                        <li><a href="{{ route('landing') }}">Beranda</a></li>
                        <li><a href="{{ route('public.books.all') }}">Semua Buku & Dokumen</a></li>
                        @auth
                            <li><a href="{{ route('admin.dokumen.index') }}">Panel Admin</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login Admin</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-lg-4 col-md-3">
                    <h6 class="fw-bold mb-2" style="color:var(--rsud-blue,#0f6ab4);">Ikuti Kami</h6>
                    <p class="text-muted mb-2">Info dan update kegiatan RSUD SLG.</p>
                    <div class="social-links d-flex mb-1">
                        <a href="https://x.com/rsudslgkediri" target="_blank"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://www.youtube.com/channel/UCm28vrxyvqhxlxAl9dr0R1A" target="_blank"><i class="bi bi-youtube"></i></a>
                        <a href="https://www.instagram.com/rsudslgkediri/" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@rsudslgkediri" target="_blank"><i class="bi bi-tiktok"></i></a>
                        <a href="https://www.facebook.com/RSUD.SLG.KEDIRI/" target="_blank"><i class="bi bi-facebook"></i></a>
                    </div>
                    <p class="small text-muted mb-0">
                        Dikelola oleh Tim IT RSUD Simpang Lima Gumul.
                    </p>
                </div>
            </div>

            <div class="copyright text-center">
                <p>© {{ date('Y') }}
                    <strong class="px-1 sitename">IT RSUD Simpang Lima Gumul</strong><br>
                    <span>All Rights Reserved</span>
                </p>
            </div>
        </div>
    </div>
</footer>


{{-- JS carousel + chat bot --}}
<script>
    // Carousel Buku Terbaru
    (function(){
        const strip = document.getElementById('latestStrip');
        if(!strip) return;

        const btnPrev = document.getElementById('btnLatestPrev');
        const btnNext = document.getElementById('btnLatestNext');

        function step(){
            return Math.max(240, Math.floor(strip.clientWidth * 0.8));
        }

        function updateState(){
            const maxScroll = strip.scrollWidth - strip.clientWidth;
            const atStart = strip.scrollLeft <= 2;
            const atEnd   = (maxScroll - strip.scrollLeft) <= 2;

            btnPrev.disabled = atStart;
            btnNext.disabled = atEnd;
        }

        btnPrev.addEventListener('click', () => {
            strip.scrollBy({left: -step(), behavior: 'smooth'});
        });
        btnNext.addEventListener('click', () => {
            strip.scrollBy({left:  step(), behavior: 'smooth'});
        });

        strip.addEventListener('scroll', () => {
            window.requestAnimationFrame(updateState);
        });

        updateState();
    })();

    // Chat Bot Si Per
    (function(){
        const toggle = document.getElementById('siper-chat-toggle');
        const panel  = document.getElementById('siper-chat-panel');
        const closeBtn = document.getElementById('siper-chat-close');
        const form   = document.getElementById('siper-chat-form');
        const input  = document.getElementById('siper-chat-input');
        const list   = document.getElementById('siper-chat-messages');

        if(!toggle || !panel || !form) return;

        function addMessage(text, sender){
            const div = document.createElement('div');
            div.className = 'siper-msg siper-' + sender;
            div.innerText = text;
            list.appendChild(div);
            list.scrollTop = list.scrollHeight;
        }

        toggle.addEventListener('click', () => {
            panel.classList.toggle('show');
        });

        if(closeBtn){
            closeBtn.addEventListener('click', () => {
                panel.classList.remove('show');
            });
        }

        form.addEventListener('submit', function(e){
            e.preventDefault();
            const text = (input.value || '').trim();
            if(!text) return;
            addMessage(text, 'user');
            input.value = '';

            fetch('{{ route('public.chatbot') }}', {
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}',
                    'Accept':'application/json'
                },
                body: JSON.stringify({ message: text })
            })
            .then(res => res.json())
            .then(data => {
                addMessage(data.reply || 'Maaf, Si Per belum mengerti pertanyaan ini.', 'bot');
            })
            .catch(() => {
                addMessage('Terjadi kesalahan saat menghubungi Si Per.', 'bot');
            });
        });
    })();
</script>
@endsection
