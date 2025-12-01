@extends('layouts.admin')
@section('title','Tambah User Baru - Admin Perpustakaan')

@section('content')
<div class="card card-vibrant p-4 p-md-5 border-top border-5"
     style="border-color: var(--rsud-blue) !important;">
    <h4 class="mb-4 pb-3 border-bottom border-light text-dark fw-bold">
        <i class="bi bi-person-plus me-2" style="color:var(--rsud-green);"></i>
        Tambah User Baru
    </h4>

    <form action="{{ route('admin.users.store') }}" method="post">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold small">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user"  {{ old('role') == 'user'  ? 'selected' : '' }}>User</option>
                </select>
                <div class="form-text small text-muted">
                    Admin: kelola semua dokumen & user.<br>
                    User: hanya kelola dokumen miliknya.
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Password <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="password" name="password" id="password" class="form-control pe-5" required>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('password')">
                        <i class="bi bi-eye-fill text-muted" id="toggleIconPassword"></i>
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Konfirmasi Password <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pe-5" required>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('password_confirmation')">
                        <i class="bi bi-eye-fill text-muted" id="toggleIconPasswordConfirmation"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between pt-4 mt-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-rsud-gradient">
                <i class="bi bi-save"></i> Simpan User
            </button>
        </div>
    </form>
</div>

<script>
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(`toggleIcon${fieldId.charAt(0).toUpperCase() + fieldId.slice(1)}`);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye-fill');
            toggleIcon.classList.add('bi-eye-slash-fill');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye-slash-fill');
            toggleIcon.classList.add('bi-eye-fill');
        }
    }
</script>
@endsection