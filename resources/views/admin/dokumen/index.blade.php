@extends('layouts.admin')
@section('title','Daftar Dokumen - Admin Perpustakaan')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
    <h4 class="mb-0 text-dark fw-bold">
        <i class="bi bi-journal-bookmark me-2" style="color:var(--rsud-blue);"></i>
        Manajemen Dokumen
    </h4>
    <a href="{{ route('admin.dokumen.create') }}" class="btn btn-sm btn-rsud-gradient">
        <i class="bi bi-plus-circle"></i> Tambah Dokumen Baru
    </a>
</div>

{{-- Search Bar Admin --}}
<form action="{{ route('admin.dokumen.index') }}" method="GET" class="mb-4">
    <div class="input-group input-group-lg card-vibrant p-2">
        <input type="text"
               name="search"
               class="form-control border-0 bg-transparent"
               placeholder="Cari dokumen, SPO, atau jurnal..."
               value="{{ request('search') }}">
        <button class="btn btn-rsud-gradient" type="submit">
            <i class="bi bi-search"></i> Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.dokumen.index') }}"
               class="btn btn-outline-secondary" type="button">
                <i class="bi bi-x-circle"></i> Reset
            </a>
        @endif
    </div>
    @if(request('search'))
        <small class="text-muted">
            Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
        </small>
    @endif
</form>

@if($dokumen->isEmpty())
    <div class="card card-vibrant p-5 text-center text-muted">
        <i class="bi bi-folder2-open display-4 mb-3" style="color: #ccc;"></i>
        <p class="lead mb-0">
            {{ request('search')
                ? 'Dokumen tidak ditemukan untuk kata kunci tersebut.'
                : 'Belum ada dokumen. Klik "Tambah Dokumen Baru" untuk memulai.' }}
        </p>
    </div>
@else
    <div class="card card-vibrant shadow-sm">
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
              <table class="table align-middle table-hover">
    <thead class="table-light">
        <tr>
            <th style="width: 50px;">No</th>
            <th>Nama Dokumen</th>
            <th>Uploader</th>
            <th style="width: 160px;">Jenis</th>
            <th>Penulis</th>                {{-- ⬅ TAMBAH --}}
            <th style="width: 100px;">Tahun</th>  {{-- ⬅ TAMBAH --}}
            <th>Deskripsi Singkat</th>
            <th style="width: 120px;">Tgl Update</th>
            <th style="width: 260px;" class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dokumen as $index => $doc)
            <tr>
                <td>
                    {{ ($dokumen->currentPage() - 1) * $dokumen->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold text-dark">
                    {{ $doc->nama_dokumen }}
                </td>
<td>{{ $doc->uploader->name ?? '-' }}</td>
                <td>
                    <span class="badge rounded-pill"
                        style="background:linear-gradient(135deg,#0f6ab4,#16a34a);">
                        {{ $doc->jenisRelasi->nama_jenis ?? 'Umum' }}
                    </span>
                </td>

                {{-- PENULIS --}}
                <td class="text-dark">
                    {{ $doc->penulis ?: '-' }}
                </td>

                {{-- TAHUN TERBIT --}}
                <td class="text-dark">
                    {{ $doc->tahun_terbit ?: '-' }}
                </td>

                <td class="text-muted">
                    {{ Str::limit($doc->deskripsi, 90) }}
                </td>

                <td>
                    <small class="text-muted">
                        {{ optional($doc->tgl_upd)->format('d/m/Y') ?? '-' }}
                    </small>
                </td>

                <td>
    @php
        $role   = session('user_role');
        $userId = session('user_id');
        $canModify = ($role === 'admin') || ($doc->user_id == $userId);
    @endphp

    <div class="d-flex flex-wrap justify-content-center gap-1">
        {{-- Baca selalu boleh --}}
        @if(method_exists($doc, 'isPdf') && $doc->isPdf())
            <a href="{{ route('admin.dokumen.show', $doc->noid_dokumen) }}"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-book"></i> Baca
            </a>
        @else
            <button class="btn btn-sm btn-outline-warning" disabled>
                <i class="bi bi-eye-slash"></i> Viewer
            </button>
        @endif

        <a href="{{ asset('storage/'.$doc->file) }}"
           target="_blank"
           class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-arrow-down"></i> Unduh
        </a>

        {{-- Edit & Hapus hanya untuk admin / pemilik --}}
        @if($canModify)
            <a href="{{ route('admin.dokumen.edit', $doc->noid_dokumen) }}"
               class="btn btn-sm btn-outline-info">
                <i class="bi bi-pencil-square"></i> Edit
            </a>

            <form method="post"
                  action="{{ route('admin.dokumen.destroy',$doc->noid_dokumen) }}"
                  onsubmit="return confirm('Hapus dokumen {{ $doc->nama_dokumen }}?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        @endif
    </div>
</td>

            </tr>
        @endforeach
    </tbody>
</table>

            </div>

            {{-- MANUAL PAGINATION --}}
            @php
                $current = $dokumen->currentPage();
                $last    = $dokumen->lastPage();
                $query   = request()->query(); // biar search tetap kebawa
            @endphp

            <div class="d-flex justify-content-between align-items-center mt-3 flex-column flex-md-row gap-2">
                <small class="text-muted">
                    Menampilkan {{ $dokumen->firstItem() }} - {{ $dokumen->lastItem() }}
                    dari {{ $dokumen->total() }} dokumen
                </small>

                @if($last > 1)
                    <nav>
                        <ul class="pagination pagination-sm mb-0">

                            {{-- Prev --}}
                            <li class="page-item {{ $current == 1 ? 'disabled' : '' }}">
                                @php
                                    $prevQuery = array_merge($query, ['page' => max(1, $current - 1)]);
                                @endphp
                                <a class="page-link"
                                   href="{{ $current == 1 ? '#' : route('admin.dokumen.index', $prevQuery) }}">
                                    &laquo;
                                </a>
                            </li>

                            {{-- Numbered pages (simple: semua page, kalau pengen bisa dibatasi range) --}}
                            @for($page = 1; $page <= $last; $page++)
                                @php
                                    $pageQuery = array_merge($query, ['page' => $page]);
                                @endphp
                                <li class="page-item {{ $page == $current ? 'active' : '' }}">
                                    <a class="page-link"
                                       href="{{ $page == $current ? '#' : route('admin.dokumen.index', $pageQuery) }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endfor

                            {{-- Next --}}
                            <li class="page-item {{ $current == $last ? 'disabled' : '' }}">
                                @php
                                    $nextQuery = array_merge($query, ['page' => min($last, $current + 1)]);
                                @endphp
                                <a class="page-link"
                                   href="{{ $current == $last ? '#' : route('admin.dokumen.index', $nextQuery) }}">
                                    &raquo;
                                </a>
                            </li>
                        </ul>
                    </nav>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
