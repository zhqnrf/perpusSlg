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

        /* Biar area DFlip full dan fleksibel */
        #flipbook-wrapper ._df_book,
        #flipbook-wrapper .dflip-book,
        #flipbook-wrapper .df-ui{
            width:100% !important;
            height:100% !important;
        }

        /* RESPONSIVE HEIGHT */
        @media (max-width: 992px){
            #flipbook-wrapper{
                height:75vh;
            }
        }

        @media (max-width: 768px){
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
        <h4 class="mb-1 fw-bold text-dark">{{ $dokuman->nama_dokumen }}</h4>
        <small class="fst-italic" style="color: var(--rsud-green);">
            {{ $dokuman->jenisRelasi->nama_jenis ?? 'Umum' }}
        </small>
        <p class="small mt-2 mb-4 text-secondary">
            {{ $dokuman->deskripsi }}
        </p>

        {{-- CONTAINER DFLIP --}}
        <div id="flipbook-wrapper">
            <div class="DFlip _df_book"
                 source="{{ asset('storage/'.$dokuman->file) }}"
                 id="flipbook_{{ $dokuman->noid_dokumen }}">
            </div>
        </div>

        <small class="text-muted mt-2 d-block">
            <i class="bi bi-hand-index-thumb me-1"></i>
            Tips: geser/scroll untuk pindah halaman, klik dua kali atau pinch untuk zoom (di HP), gunakan toolbar DFlip di bawah untuk kontrol lain.
        </small>
    </div>

    {{-- CSS DFLIP --}}
    <link rel="stylesheet" href="{{ asset('dflip/css/themify-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dflip/css/dflip.min.css') }}">

    {{-- JS LIBRARIES KHUSUS HALAMAN INI --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('dflip/js/dflip.min.js') }}"></script>
@endsection
