@extends('layouts.admin')
@section('title','Login Admin Perpustakaan')

@section('content')

<div class="row justify-content-center pt-md-5 pt-3"> <div class="col-12 col-sm-8 col-md-6 col-lg-4"> <div class="card card-vibrant p-4 p-md-5 text-center border-top border-5" style="border-color: var(--rsud-blue) !important;"> <i class="bi bi-person-lock display-3 mb-2" style="color:var(--rsud-blue);"></i> <h4 class="fw-bold mb-1 text-dark">Admin Akses RSUD SLG</h4> <p class="small text-muted mb-4">Silakan login untuk mengelola koleksi.</p>

    <form action="{{ route('login.post') }}" method="post">
      @csrf

      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Alamat Email" value="{{ old('email') }}" required>
      </div>

      <div class="mb-4 position-relative">
        <input type="password" name="password" id="password" class="form-control pe-5" placeholder="Password" required>
        <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword()">
          <i class="bi bi-eye-fill text-muted" id="toggleIcon"></i>
        </span>
        {{-- <div class="form-text text-muted small mt-2">Default: admin@mail.com | admin123</div> --}}
      </div>

      <div class="d-grid">
        <button class="btn btn-rsud-gradient btn-lg shadow-sm" type="submit">
          <i class="bi bi-box-arrow-in-right"></i> MASUK
        </button>
      </div>
      <div class="text-center mt-3">
        <a href="{{ route('landing') }}" class="small text-secondary text-decoration-none">← Kembali ke Beranda</a>
      </div>
    </form>
  </div>
</div>
</div> <script> function togglePassword() { const passwordInput = document.getElementById('password'); const toggleIcon = document.getElementById('toggleIcon'); if (passwordInput.type === 'password') { passwordInput.type = 'text'; toggleIcon.classList.remove('bi-eye-fill'); toggleIcon.classList.add('bi-eye-slash-fill'); } else { passwordInput.type = 'password'; toggleIcon.classList.remove('bi-eye-slash-fill'); toggleIcon.classList.add('bi-eye-fill'); } } </script>
@endsection