@extends('layouts.admin')
@section('title','Edit User - Admin Perpustakaan')

@section('content')
<div class="card card-vibrant p-4 p-md-5 border-top border-5"
     style="border-color: var(--rsud-green) !important;">
    <h4 class="mb-4 pb-3 border-bottom border-light text-dark fw-bold">
        <i class="bi bi-pencil-square me-2" style="color:var(--rsud-blue);"></i>
        Edit User: {{ $user->name }}
    </h4>

    <form action="{{ route('admin.users.update', $user->id) }}" method="post">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold small">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user"  {{ old('role', $user->role) == 'user'  ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Password Baru</label>
                <div class="position-relative">
                    <input type="password" name="password" id="password" class="form-control pe-5">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('password')">
                        <i class="bi bi-eye-fill text-muted" id="toggleIconPassword"></i>
                    </span>
                </div>
                <div class="form-text small text-muted">
                    Kosongkan jika tidak ingin mengubah password.
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Konfirmasi Password Baru</label>
                <div class="position-relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pe-5">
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
                <i class="bi bi-save"></i> Simpan Perubahan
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