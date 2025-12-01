@extends('layouts.admin')
@section('title','Edit Dokumen - Admin Perpustakaan')

@section('content')
<div class="card card-vibrant p-4 p-md-5 border-top border-5"
     style="border-color: var(--rsud-blue) !important;">
    <h4 class="mb-4 pb-3 border-bottom border-light text-dark fw-bold">
        <i class="bi bi-pencil-square me-2" style="color:var(--rsud-blue);"></i>
        Edit Dokumen
    </h4>

    <form action="{{ route('admin.dokumen.update', $dokuman->noid_dokumen) }}"
          method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold small">
                Nama Dokumen <span class="text-danger">*</span>
            </label>
            <input type="text"
                   name="nama_dokumen"
                   class="form-control @error('nama_dokumen') is-invalid @enderror"
                   value="{{ old('nama_dokumen', $dokuman->nama_dokumen) }}"
                   required>
            @error('nama_dokumen')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
  <div class="mb-3">
        <label class="form-label fw-bold small">Penulis</label>
        <input type="text" name="penulis" class="form-control"
               value="{{ old('penulis', $dokuman->penulis) }}" placeholder="Contoh: dr. Andi, Sp.PD">
      </div>

      {{-- Tahun Terbit --}}
      <div class="mb-3">
        <label class="form-label fw-bold small">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control"
               value="{{ old('tahun_terbit', $dokuman->tahun_terbit) }}"
               placeholder="Contoh: 2024" min="1900" max="{{ date('Y') + 1 }}">
      </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">
                Jenis Dokumen <span class="text-danger">*</span>
            </label>
            <select name="jenis"
                    class="form-select @error('jenis') is-invalid @enderror"
                    required>
                <option value="">Pilih Jenis</option>
                @foreach($jenis as $j)
                    <option value="{{ $j->noid_jenisdoc }}"
                            {{ old('jenis', $dokuman->jenis) == $j->noid_jenisdoc ? 'selected' : '' }}>
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach
            </select>
            @error('jenis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Info file lama --}}
        <div class="mb-3">
            <label class="form-label fw-bold small">File Saat Ini</label>
            <div class="d-flex align-items-center gap-2">
                @if($dokuman->file)
                    <a href="{{ asset('storage/'.$dokuman->file) }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark"></i> Lihat File
                    </a>
                    <small class="text-muted">
                        {{ $dokuman->file }}
                    </small>
                @else
                    <small class="text-muted">Tidak ada file tersimpan.</small>
                @endif
            </div>
        </div>

 <div class="mb-3">
    <label class="form-label fw-bold small">
        Ganti File (Opsional, PDF saja)
    </label>
    <input type="file"
           name="file"
           class="form-control @error('file') is-invalid @enderror">
    <div class="form-text text-muted">
        Kosongkan jika tidak ingin mengganti file. Hanya PDF, maks 20MB.
    </div>
    @error('file')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


        <div class="mb-4">
            <label class="form-label fw-bold small">Cuplikan/Sinopsis</label>
            <textarea name="deskripsi"
                      rows="4"
                      class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Deskripsi singkat dokumen yang informatif">{{ old('deskripsi', $dokuman->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between pt-3">
            <a href="{{ route('admin.dokumen.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-rsud-gradient">
                <i class="bi bi-save"></i> Update Dokumen
            </button>
        </div>
    </form>
</div>
@endsection
