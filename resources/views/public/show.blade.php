@extends('layouts.admin')

@section('title', 'Baca Dokumen - '.$dokuman->nama_dokumen)

@section('content')
    {{-- STYLE KHUSUS HALAMAN INI --}}
    <style>
        #flipbook-wrapper{
            height:85vh;
            border-radius:1rem;
            overflow:hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,.15);
            border: 5px solid var(--rsud-blue);
            background:#fcfcfc;
            position:relative;
        }

        /* pastikan area DFlip benar-benar full responsif */
        #flipbook-wrapper ._df_book,
        #flipbook-wrapper .dflip-book,
        #flipbook-wrapper .df-ui{
            width:100% !important;
            height:100% !important;
        }

        /* KARTU UTAMA META DOKUMEN */
        .doc-meta-card{
            border-radius:1rem;
            background:linear-gradient(135deg,rgba(52,116,210,0.06),rgba(0,150,136,0.04));
            border:1px solid rgba(52,116,210,0.22);
            box-shadow:0 10px 25px rgba(15,23,42,0.12);
        }

        .doc-meta-title{
            font-family:'Roboto Slab', system-ui;
            letter-spacing:.02em;
        }

        /* CHIP / PIL JENIS DOKUMEN & PENULIS */
        .doc-pill{
            display:inline-flex;
            align-items:center;
            gap:.4rem;
            padding:.25rem .75rem;
            border-radius:999px;
            font-size:.78rem;
            font-weight:600;
            background:rgba(52,116,210,0.09);
            color:#0f172a;
            border:1px solid rgba(148,163,184,0.45);
        }

        .doc-pill i{
            font-size:.9rem;
        }

        .doc-meta-row{
            margin-top:1.25rem;
        }

        /* BOX-BIBLIOGRAFI (PENULIS, TAHUN, KETERANGAN) */
        .meta-box{
            height:100%;
            padding:.9rem 1.05rem;
            border-radius:.9rem;
            background:rgba(255,255,255,0.9);
            border:1px solid rgba(148,163,184,0.55);
            box-shadow:0 4px 12px rgba(15,23,42,0.08);
            display:flex;
            flex-direction:column;
            gap:.15rem;
            position:relative;
        }

        .meta-box::before{
            content:'';
            position:absolute;
            inset:0;
            border-radius:.9rem;
            border:1px dashed rgba(52,116,210,0.35);
            pointer-events:none;
            opacity:.65;
        }

        .meta-label{
            font-size:.78rem;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.06em;
            color:#64748b;
        }

        .meta-value{
            font-size:.9rem;
            font-weight:500;
            color:#0f172a;
            line-height:1.35;
        }

        .meta-value-muted{
            color:#94a3b8;
            font-style:italic;
        }

        /* RESPONSIVE */
        @media (max-width: 992px){
            #flipbook-wrapper{
                height:75vh;
            }
        }

        @media (max-width: 768px){
            .doc-meta-card{
                padding:1rem 1.1rem !important;
            }
            .doc-meta-title{
                font-size:1.05rem;
            }
            .doc-meta-row{
                margin-top:.9rem;
            }
            .meta-box{
                margin-bottom:.55rem;
            }
            #flipbook-wrapper{
                height:70vh;
                border-width:3px;
            }
        }

        @media (max-width: 576px){
            #flipbook-wrapper{
                height:65vh;
                border-width:2px;
                border-radius:.8rem;
            }
            .doc-meta-card{
                margin-bottom:1rem;
            }
            .meta-box{
                padding:.75rem .85rem;
            }
        }
    </style>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dokumen.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
        <div class="text-muted small">
            <i class="bi bi-info-circle me-1" style="color:var(--rsud-blue);"></i> Mode Baca Admin
        </div>
    </div>

    <div class="card card-vibrant p-4">
        <div class="doc-meta-card p-3 p-md-4 mb-3">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                <div>
                    <h4 class="fw-bold text-dark doc-meta-title mb-1">
                        {{ $dokuman->nama_dokumen }}
                    </h4>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        {{-- Jenis dokumen --}}
                        <span class="doc-pill">
                            <i class="bi bi-folder"></i>
                            {{ optional($dokuman->jenisRelasi)->nama_jenis ?? 'Umum' }}
                        </span>

                        {{-- Tahun + Penulis versi ringkas --}}
                        @if($dokuman->penulis || $dokuman->tahun_terbit)
                            <span class="doc-pill" style="background:rgba(0,150,136,0.16);">
                                <i class="bi bi-book"></i>
                                @if($dokuman->penulis)
                                    {{ $dokuman->penulis }}
                                @endif
                                @if($dokuman->tahun_terbit)
                                    <span>({{ $dokuman->tahun_terbit }})</span>
                                @endif
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Tgl update / upload --}}
                @if($dokuman->tgl_upd)
                    <div class="text-md-end mt-2 mt-md-0">
                        <small class="text-muted d-block">
                            <i class="bi bi-calendar-event"></i>
                            Update terakhir:
                        </small>
                        <small class="fw-semibold" style="color:var(--rsud-teal-dark);">
                            {{ \Carbon\Carbon::parse($dokuman->tgl_upd)->format('d/m/Y H:i') }}
                        </small>
                    </div>
                @endif
            </div>

            {{-- GRID DETAIL BIBLIOGRAFI --}}
            <div class="row doc-meta-row">
                <div class="col-md-6">
                    <div class="meta-box">
                        <span class="meta-label">
                            <i class="bi bi-person-lines-fill me-1"></i>Penulis
                        </span>
                        <span class="meta-value {{ $dokuman->penulis ? '' : 'meta-value-muted' }}">
                            {{ $dokuman->penulis ?: 'Tidak tercantum' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6 mt-2 mt-md-0">
                    <div class="meta-box">
                        <span class="meta-label">
                            <i class="bi bi-calendar2-event me-1"></i>Tahun Terbit
                        </span>
                        <span class="meta-value {{ $dokuman->tahun_terbit ? '' : 'meta-value-muted' }}">
                            {{ $dokuman->tahun_terbit ?: '—' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-12 mt-2">
                    <div class="meta-box">
                        <span class="meta-label">
                            <i class="bi bi-journal-text me-1"></i>Sinopsis
                        </span>
                        <span class="meta-value {{ $dokuman->deskripsi ? '' : 'meta-value-muted' }}">
                            {{ $dokuman->deskripsi ? Str::limit($dokuman->deskripsi, 80) : 'Belum ada deskripsi.' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTAINER DFLIP --}}
        <div id="flipbook-wrapper">
            <div class="DFlip _df_book"
                 source="{{ asset('storage/'.$dokuman->file) }}"
                 id="flipbook_{{ $dokuman->noid_dokumen }}">
            </div>
        </div>

        <small class="text-muted mt-2 d-block">
            <i class="bi bi-hand-index-thumb me-1"></i>
            Tips baca: scroll untuk geser halaman, zoom dengan klik dua kali / pinch (di HP), dan gunakan ikon toolbar DFlip di bawah.
        </small>
    </div>

    <link rel="stylesheet" href="{{ asset('dflip/css/themify-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dflip/css/dflip.min.css') }}">

    {{-- JS LIBRARIES KHUSUS HALAMAN INI --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('dflip/js/dflip.min.js') }}"></script>
@endsection
