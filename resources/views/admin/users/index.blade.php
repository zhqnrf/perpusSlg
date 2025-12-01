@extends('layouts.admin')
@section('title','Manajemen User - Admin Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-light">
    <h4 class="mb-0 text-dark fw-bold">
        <i class="bi bi-people-fill me-2" style="color:var(--rsud-blue);"></i>
        Manajemen User
    </h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-rsud-gradient">
        <i class="bi bi-person-plus"></i> Tambah User Baru
    </a>
</div>

@if($users->isEmpty())
    <div class="card card-vibrant p-5 text-center text-muted">
        <i class="bi bi-person-x display-4 mb-3" style="color:#ccc;"></i>
        <p class="lead mb-0">Belum ada user terdaftar.</p>
    </div>
@else
    <div class="card card-vibrant shadow-sm">
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th style="width:120px;">Role</th>
                            <th style="width:180px;">Dibuat</th>
                            <th style="width:180px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $i => $user)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $user->name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge rounded-pill"
                                              style="background:linear-gradient(135deg,#0f6ab4,#16a34a);">
                                            <i class="bi bi-shield-lock me-1"></i> Admin
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-outline"
                                              style="border:1px solid var(--rsud-blue);color:var(--rsud-blue);background:#f5f8ff;">
                                            <i class="bi bi-person-badge me-1"></i> User
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ optional($user->created_at)->format('d/m/Y H:i') ?? '-' }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        @if($user->id != session('user_id'))
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger delete-user"
                                                    data-user-id="{{ $user->id }}"
                                                    data-user-name="{{ $user->name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tangani klik tombol delete
    const deleteButtons = document.querySelectorAll('.delete-user');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            
            Swal.fire({
                title: 'Hapus User?',
                html: `Apakah Anda yakin ingin menghapus user <strong>"${userName}"</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-danger',
                    cancelButton: 'btn btn-secondary'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat form untuk submit
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ url('admin/users') }}/${userId}`;
                    form.style.display = 'none';
                    
                    // Tambahkan CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    
                    // Tambahkan method spoofing
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    
                    form.appendChild(csrfToken);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Sedang menghapus user',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Submit form
                    form.submit();
                }
            });
        });
    });

    // Tampilkan SweetAlert untuk status sukses/error dari session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#0f6ab4',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif
});
</script>
@endpush