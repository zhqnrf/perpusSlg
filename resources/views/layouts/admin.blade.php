<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Perpustakaan RSUD SLG')</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="dflip/css/themify-icons.min.css" rel="stylesheet" type="text/css" />
  {{-- CDN: Bootstrap 5, Icons, Google Fonts --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;700&family=Roboto+Slab:wght@700&display=swap" rel="stylesheet">
<link href="https://rsudslg.kedirikab.go.id/asset_compro/img/logo/Logo.png" rel="icon">
  <style>
    :root{
      --rsud-blue:#3474d2;
      --rsud-green:#5cb85c;
      --rsud-orange:#f0ad4e;
      --bg-light-start:#ffffff;
      --bg-light-end:#f5f8fa;
      --card-bg:#ffffff;
      --shadow-soft: 0 8px 25px rgba(0, 0, 0, 0.05);
      --shadow-strong: 0 12px 35px rgba(52, 116, 210, 0.2);
    }
    body{
      min-height:100vh;
      background: linear-gradient(135deg, var(--bg-light-start) 0%, var(--bg-light-end) 100%);
      color: #333;
      font-family: 'Quicksand', sans-serif;
    }
    a { text-decoration: none; }
    .header-font { font-family: 'Roboto Slab', serif; }
    .navbar{
      background: var(--card-bg);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    .navbar-brand{
      font-weight:700;
      color: #2c3e50 !important;
    }
    .card-vibrant{
      background:var(--card-bg);
      border:1px solid #eee;
      border-radius:1.5rem;
      box-shadow:var(--shadow-soft);
      transition: all .3s ease;
    }
    .card-vibrant:hover{
      transform: translateY(-5px);
      box-shadow: var(--shadow-strong);
    }
    .btn-rsud-gradient{
      background: linear-gradient(45deg, var(--rsud-blue), var(--rsud-green));
      border: none;
      color: white;
      font-weight: 700;
      transition: transform .2s, box-shadow .2s;
    }
    .btn-rsud-gradient:hover{
      transform: scale(1.02);
      box-shadow: 0 5px 15px rgba(52, 116, 210, 0.4);
      color: white;
    }
    .text-rsud-gradient {
        background: linear-gradient(45deg, var(--rsud-blue), var(--rsud-orange));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
    }
    .form-control:focus {
      border-color: var(--rsud-blue);
      box-shadow: 0 0 0 0.25rem rgba(52, 116, 210, 0.2);
    }

    /* Sidebar manual */
    .sidebar-card {
      border-radius: 1.25rem;
      box-shadow: var(--shadow-soft);
    }
    .sidebar-title {
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #6c757d;
    }
    .sidebar-link {
      display: flex;
      align-items: center;
      gap: .5rem;
      padding: .55rem .75rem;
      border-radius: .75rem;
      font-size: .9rem;
      color: #495057;
      transition: background .2s, transform .15s;
    }
    .sidebar-link:hover {
      background: rgba(52,116,210,0.06);
      transform: translateX(2px);
      color: #1f3b75;
    }
    .sidebar-link.active {
      background: linear-gradient(45deg, rgba(52,116,210,0.12), rgba(92,184,92,0.12));
      color: #1f3b75;
      font-weight: 600;
    }
    .sidebar-link i {
      font-size: 1rem;
    }
    @media (max-width: 991.98px){
      .sidebar-card{
        margin-bottom: 1.5rem;
      }
    }
  </style>

  @stack('head')
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light mb-5 sticky-top">
    <div class="container">
     <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('landing') }}">
    <img src="https://rsudslg.kedirikab.go.id/asset_compro/img/logo/Logo.png"
         alt="Logo RSUD SLG"
         style="height:32px; width:auto; margin-right:10px;">

    <div style="line-height:1; display:flex; flex-direction:column;">
        <span style="font-size:1.5rem; font-weight:1000; color:#0f6ab4;">Perpustakaan</span>
        <span style="font-size:0.75rem; font-weight:500; color:#16a34a;">RSUD Simpang Lima Gumul</span>
    </div>
</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('landing') }}">
              <i class="bi bi-house-door"></i> Beranda
            </a>
          </li>

          {{-- ✅ Cek login pakai user_id --}}
          @if(session('user_id'))
            <li class="nav-item">
              <a class="nav-link fw-bold" style="color:var(--rsud-green);"
                 href="{{ route('admin.dokumen.index') }}">
                <i class="bi bi-person-workspace"></i>
                {{ session('user_role') === 'admin' ? 'Admin Area' : 'Area User' }}
              </a>
            </li>
            <li class="nav-item ms-md-2">
              <form action="{{ route('logout') }}" method="post" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger" type="submit">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </button>
              </form>
            </li>
          @else
            <li class="nav-item ms-md-2">
              <a href="{{ route('login') }}" class="btn btn-sm btn-rsud-gradient">
                <i class="bi bi-person-lock"></i> Admin Login
              </a>
            </li>
          @endif
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mb-5">
    {{-- Alerts --}}
    @if(session('ok'))
      <div class="alert alert-success alert-dismissible fade show card-vibrant p-3 mb-4" role="alert"
           style="border-left: 5px solid var(--rsud-green);">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show card-vibrant p-3 mb-4" role="alert"
           style="border-left: 5px solid var(--rsud-orange);">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show card-vibrant p-3 mb-4" role="alert"
           style="border-left: 5px solid var(--rsud-orange);">
        <h6 class="alert-heading small fw-bold">Terjadi Kesalahan:</h6>
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    {{-- ✅ Sidebar hanya kalau user login (user_id ada) --}}
    @if(session('user_id'))
  <div class="row">
    <div class="col-lg-3">
      <div class="card card-vibrant sidebar-card p-3">
        <div class="d-flex align-items-center mb-3">
          <div class="rounded-circle d-flex align-items-center justify-content-center me-2"
               style="width:36px;height:36px;background:rgba(52,116,210,0.08);">
            <i class="bi bi-person-badge" style="color:var(--rsud-blue);"></i>
          </div>
          <div>
            <div class="small text-muted">Login sebagai</div>
            <div class="fw-semibold">
              {{ session('user_name') ?? 'Pengguna' }}
            </div>
            <small class="fw-semibold text-capitalize" style="font-size:11px;color:var(--rsud-green);">
              {{ session('user_role') ?? 'user' }}
            </small>
          </div>
        </div>

        <div class="mb-2 sidebar-title">Menu</div>
        <div class="d-flex flex-column gap-1">
          {{-- Dokumen --}}
          <a href="{{ route('admin.dokumen.index') }}"
             class="sidebar-link {{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i>
            <span>Manajemen Dokumen</span>
          </a>

          {{-- Master Jenis Dokumen (khusus admin) --}}
          @if(session('user_role') === 'admin')
            <a href="{{ route('admin.jenis.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.jenis.*') ? 'active' : '' }}">
              <i class="bi bi-tags"></i>
              <span>Master Jenis Dokumen</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
              <i class="bi bi-people-fill"></i>
              <span>Manajemen User</span>
            </a>
          @endif

          {{-- Link ke landing publik --}}
          {{-- <a href="{{ route('landing') }}" class="sidebar-link">
            <i class="bi bi-globe2"></i>
            <span>Lihat Halaman Publik</span>
          </a> --}}

          {{-- Logout --}}
          <form action="{{ route('logout') }}" method="post" class="mt-2">
            @csrf
            <button type="submit" class="w-100 btn btn-sm btn-outline-danger">
              <i class="bi bi-box-arrow-right"></i> Logout
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-9 mt-4 mt-lg-0">
      @yield('content')
    </div>
  </div>
@else
  {{-- Belum login → tampilan publik biasa --}}
  @yield('content')
@endif

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('script')
</body>
</html>
