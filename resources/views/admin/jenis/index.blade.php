@extends('layouts.admin')

@section('title','Master Jenis Dokumen')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
    .jenis-badge{
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:3px 10px;
        border-radius:999px;
        background:rgba(15,106,180,0.08);
        color:#0f172a;
        font-size:11px;
    }
    .jenis-badge i{
        font-size:12px;
        color:#0f6ab4;
    }
    .table-jenis tbody tr:hover{
        background-color:#f1f5f9;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:var(--rsud-blue,#0f6ab4);">
            <i class="bi bi-tags"></i> Master Jenis Dokumen
        </h3>
        <small class="text-muted">
            Kelola daftar jenis/kategori dokumen perpustakaan.
        </small>
    </div>
    <button class="btn btn-sm btn-primary"
            style="border-radius:999px;"
            data-bs-toggle="modal"
            data-bs-target="#modalJenis"
            onclick="openCreateJenis()">
        <i class="bi bi-plus-circle"></i> Tambah Jenis
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-vibrant p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="jenis-badge">
            <i class="bi bi-info-circle"></i>
            <span>Total jenis: {{ $list->count() }}</span>
        </div>

        <div class="input-group input-group-sm" style="max-width:260px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchJenis" class="form-control"
                   placeholder="Cari nama jenis...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle table-jenis" id="jenisTable">
            <thead>
                <tr class="text-muted">
                    <th style="width:60px;">No</th>
                    <th>Nama Jenis</th>
                    <th style="width:140px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($list as $index => $jenis)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>
                            {{ $jenis->nama_jenis ?? '—' }}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary me-1"
                                    onclick="openEditJenis({{ $jenis->id }}, @json($jenis->nama_jenis))">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('admin.jenis.destroy',$jenis) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus jenis ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <i class="bi bi-folder2-open"></i>
                            <div class="mt-1">Belum ada jenis dokumen yang terdaftar.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah / Edit Jenis --}}
<div class="modal fade" id="modalJenis" tabindex="-1" aria-labelledby="modalJenisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;">
            <form method="POST" id="formJenis">
                @csrf
                <input type="hidden" id="methodField" name="_method" value="POST">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalJenisLabel">
                        Tambah Jenis Dokumen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="namaJenis" class="form-label">
                            Nama Jenis
                            <span class="text-muted small">(boleh dikosongkan)</span>
                        </label>
                        <input type="text" name="nama_jenis" id="namaJenis"
                               class="form-control"
                               placeholder="Contoh: Panduan Klinis, Kebijakan, Laporan Tahunan">
                    </div>

                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle"></i>
                        Nama jenis boleh kosong, tapi disarankan diisi agar koleksi tertata rapi.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Search sederhana di tabel
    document.getElementById('searchJenis')?.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#jenisTable tbody tr');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });

    // Open modal untuk create
    function openCreateJenis() {
        const form = document.getElementById('formJenis');
        const methodField = document.getElementById('methodField');
        const namaInput = document.getElementById('namaJenis');

        form.action = "{{ route('admin.jenis.store') }}";
        methodField.value = 'POST';
        namaInput.value = '';

        document.getElementById('modalJenisLabel').innerText = 'Tambah Jenis Dokumen';
    }

    // Open modal untuk edit
    function openEditJenis(id, nama) {
        const form = document.getElementById('formJenis');
        const methodField = document.getElementById('methodField');
        const namaInput = document.getElementById('namaJenis');

        form.action = "{{ url('admin/jenis') }}/" + id;
        methodField.value = 'PUT';
        namaInput.value = nama || '';

        document.getElementById('modalJenisLabel').innerText = 'Edit Jenis Dokumen';

        const modal = new bootstrap.Modal(document.getElementById('modalJenis'));
        modal.show();
    }
</script>
@endsection
