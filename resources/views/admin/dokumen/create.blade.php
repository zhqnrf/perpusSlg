@extends('layouts.admin')
@section('title','Tambah Dokumen - Admin Perpustakaan')

@section('content')
  <div class="card card-vibrant p-4 p-md-5 border-top border-5" style="border-color: var(--rsud-orange) !important;">
    <h4 class="mb-4 pb-3 border-bottom border-light text-dark fw-bold">
      <i class="bi bi-plus-circle me-2" style="color:var(--rsud-blue);"></i> Tambah Koleksi Dokumen Baru
    </h4>

    <form action="{{ route('admin.dokumen.store') }}" method="post" enctype="multipart/form-data">
      @csrf

      {{-- Nama --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">Nama Dokumen <span class="text-danger">*</span></label>
        <input type="text" name="nama_dokumen" class="form-control" value="{{ old('nama_dokumen') }}" required>
      </div>

      {{-- Penulis --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}" placeholder="Contoh: dr. Andi, Sp.PD">
      </div>

      {{-- Tahun Terbit --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control"
               value="{{ old('tahun_terbit') }}"
               placeholder="Contoh: 2024" min="1900" max="{{ date('Y') + 1 }}">
      </div>

      {{-- Jenis Dokumen --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">Jenis Dokumen <span class="text-danger">*</span></label>
        <select name="jenis" class="form-select" required>
            <option value="">Pilih Jenis</option>
            @foreach($jenis as $j)
                <option value="{{ $j->noid_jenisdoc }}" {{ old('jenis') == $j->noid_jenisdoc ? 'selected' : '' }}>
                    {{ $j->nama_jenis }}
                </option>
            @endforeach
        </select>
      </div>

      {{-- File PDF --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">File (PDF saja) <span class="text-danger">*</span></label>
        <input type="file" name="file" class="form-control" accept="application/pdf" required>
        <div class="form-text text-muted">
          Maksimal 20 MB. Hanya file <strong>PDF</strong> yang dapat diunggah & ditampilkan di viewer.
        </div>
      </div>

      {{-- Deskripsi --}}
      <div class="mb-4">
        <label class="form-label fw-bold small">Cuplikan/ Sinopsis</label>
        <textarea name="deskripsi" rows="4" class="form-control"
                  placeholder="Deskripsi singkat dokumen yang informatif">{{ old('deskripsi') }}</textarea>
      </div>

      <div class="d-flex justify-content-between pt-3">
        <a href="{{ route('admin.dokumen.index') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button class="btn btn-rsud-gradient">
          <i class="bi bi-save"></i> Simpan Dokumen
        </button>
      </div>
    </form>
  </div>
@endsection
