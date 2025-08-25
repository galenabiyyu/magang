{{-- resources/views/superadmin/admin-list.blade.php --}}
@extends('partials.login')
@section('title','Daftar Admin')

@section('content')
<div class="container py-5">
  <div class="mb-4 text-center">
    <h3 class="fw-bold text-primary">Daftar Admin</h3>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-4">

    {{-- Kartu Tambah Admin --}}
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('superadmin.admin.create') }}" 
         class="card h-100 border-2 border-dashed rounded-4 text-center text-decoration-none d-flex align-items-center justify-content-center"
         style="border-style: dashed !important; color: #555;">
        <div class="d-flex flex-column align-items-center justify-content-center">
          <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" 
               style="width: 90px; height: 90px; font-size: 2rem; background: #e0e0e0; color: #555;">
            +
          </div>
          <h5 class="fw-semibold">Tambah Admin</h5>
        </div>
      </a>
    </div>

    {{-- Daftar Admin --}}
    @forelse ($admins as $admin)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 position-relative">
        <div class="card shadow-sm h-100 border-0 rounded-4 overflow-hidden hover-shadow position-relative">

          {{-- Dropdown titik tiga --}}
          <div class="position-absolute top-0 end-0 m-2">
            <div class="dropdown">
              <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-three-dots-vertical fs-5"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <button class="dropdown-item edit-admin-btn" 
                          data-id="{{ $admin->id }}" 
                          data-name="{{ $admin->name }}" 
                          data-email="{{ $admin->email }}">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                  </button>
                </li>
                <li>
                  <form action="{{ route('superadmin.admin.destroy',$admin->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          </div>

          <div class="card-body text-center d-flex flex-column align-items-center justify-content-center p-4">
            @php
                $colors = ['#FF6B6B', '#6BCB77', '#4D96FF', '#FFD93D', '#FF6EC7', '#845EC2', '#00C9A7'];
                $colorIndex = ord(strtoupper(substr($admin->name,0,1))) % count($colors);
                $avatarColor = $colors[$colorIndex];
            @endphp
            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" 
                 style="width: 90px; height: 90px; font-size: 2rem; background: {{ $avatarColor }}; color: #fff; font-weight: bold;">
              {{ strtoupper(substr($admin->name,0,1)) }}
            </div>

            <h5 class="card-title mb-1 fw-semibold">{{ $admin->name }}</h5>
            <p class="card-text text-muted mb-0">{{ $admin->email }}</p>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-person-x fs-1 mb-2"></i>
        <p class="mb-0">Belum ada admin.</p>
      </div>
    @endforelse
  </div>
</div>

{{-- Modal Edit Admin --}}
<div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"> {{-- Tambahkan modal-lg --}}
    <form method="POST" id="editAdminForm">
      @csrf
      @method('PUT')
      <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="editAdminModalLabel">
            <i class="bi bi-pencil-square me-2"></i> Edit Admin
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-5"> {{-- Perbesar padding --}}
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="name" class="form-control" id="editName" placeholder="Masukkan username" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-light"><i class="bi bi-envelope-fill"></i></span>
                <input type="email" name="email" class="form-control" id="editEmail" placeholder="Masukkan email" required>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0 p-4">
          <button type="submit" class="btn btn-primary px-5 shadow-sm">
            <i class="bi bi-check-lg me-1"></i> Simpan
          </button>
          <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
            <i class="bi bi-x-lg me-1"></i> Batal
          </button>
        </div>
      </div>
    </form>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    var editButtons = document.querySelectorAll('.edit-admin-btn');
    var editModal = new bootstrap.Modal(document.getElementById('editAdminModal'));
    var editForm = document.getElementById('editAdminForm');

    editButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.dataset.id;
            var name = this.dataset.name;
            var email = this.dataset.email;

            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;

            editForm.action = '/superadmin/admin/' + id;
            editModal.show();
        });
    });
});
</script>
@endsection
