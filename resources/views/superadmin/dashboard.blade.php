@extends('layouts.app')
@section('title','Dashboard Superadmin')

@section('content')
<style>
/* ---------- Global Styles ---------- */
html, body { height: 100%; margin: 0; padding: 0; }
body { display: flex; flex-direction: column; }

/* Hover tombol */
.btn-gradient, button:hover {
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.btn-gradient:hover, button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

/* Foto mentor hover */
#photoPreview:hover { transform: scale(1.08); transition: transform 0.3s ease; }
#photoPreview-container:hover #photoIcon { opacity: 1; transform: translate(-50%, -50%) scale(1.1); transition: all 0.3s ease; }

/* Cursor custom */
.cursor-pointer { cursor: pointer; }

/* Floating label input */
.form-group { position: relative; margin-bottom: 1.5rem; }
.form-control-custom { width: 100%; padding: 1rem 0.75rem 0.25rem 0.75rem; border-radius: 0.6rem; border: 1px solid #ced4da; transition: all 0.3s ease; background-color: #fff; }
.form-control-custom:focus { outline: none; border-color: #4e73df; box-shadow: 0 0 8px rgba(78, 115, 223, 0.25); }
.form-control-custom:focus + label,
.form-control-custom:not(:placeholder-shown) + label { top: 0.2rem; left: 0.75rem; font-size: 0.85rem; color: #4e73df; font-weight: 500; }
.form-group label { position: absolute; left: 0.75rem; top: 1rem; color: #6c757d; pointer-events: none; transition: all 0.3s ease; background: #f9f9f9; padding: 0 0.25rem; }

/* Custom select */
.form-select-custom { width: 100%; padding: 1rem 0.75rem 0.25rem 0.75rem; border-radius: 0.6rem; border: 1px solid #ced4da; appearance: none; transition: all 0.3s ease; background: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gray"><path d="M4 6l4 4 4-4"/></svg>') no-repeat right 0.75rem center; background-size: 1rem 1rem; }
.form-select-custom:focus { border-color: #4e73df; box-shadow: 0 0 8px rgba(78, 115, 223, 0.25); outline: none; }

/* ---------- Hero Section ---------- */
.hero-section { padding: 60px 0; text-align: center; }
.hero-title-line1, .hero-title-line2 { font-size: 4.6rem; font-weight: 700; color: #2c2c6c; margin: 0; }
.hero-title-line2 .highlight { background: linear-gradient(to right, #2b60da, #5c9ad6, #c1e5ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.hero-subtext { color: #8fa8c8; margin-top: 30px; font-weight: 700; font-size: 1.7rem; }

/* ---------- Buttons ---------- */
.btn-add-mentor { background: linear-gradient(to right, #2b60da, #5c9ad6, #c1e5ff); color: #fff; border: none; border-radius: 50px; padding: 6px 26px; font-weight: bold; }

/* Card hover */
.mentor-card:hover { transform: translateY(-5px); }

/* Full width image */
.full-wrapper { width: 100%; overflow: hidden; margin-top: 20px; }
.gedung-image { width: 100%; height: 650px; object-fit: cover; display: block; }

/* Row adjustment */
.row { margin-left: 0 !important; margin-right: 0 !important; }

/* Footer */
.footer { background-color: #003366; color: white; padding: 3rem 0 0; width: 100%; overflow-x: hidden; flex-shrink: 0; }
.footer-bottom { background-color: #001f33; padding: 1rem 0; width: 100%; }
.footer a { color: white; text-decoration: none; margin-right: 10px; }
.footer a:hover { text-decoration: underline; }
.footer-logo { height: 60px; margin-bottom: 1rem; }

/* Icon circle */
.icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; }

/* Hover scale */
.hover-scale { transition: transform 0.3s, box-shadow 0.3s; }
.hover-scale:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }

/* Dropdown filter */
.dropdown-filter .dropdown-toggle { border-radius: 50px; padding: 8px 20px; font-weight: 600; transition: all 0.3s; }
.dropdown-filter .dropdown-toggle:hover { background-color: #2b60da; color: #fff; border-color: #2b60da; }
.dropdown-filter .dropdown-menu { min-width: 220px; border-radius: 10px; padding: 0.5rem 0; transition: all 0.3s; }
.dropdown-filter .dropdown-item { padding: 8px 15px; transition: all 0.2s; border-radius: 8px; color: #2c2c6c; }
.dropdown-filter .dropdown-item:hover { background-color: #e6f0ff; color: #2b60da; }
.dropdown-filter .dropdown-item i { min-width: 20px; }

/* Mentor Card Fixed Height */
.mentor-card { display: flex; flex-direction: column; justify-content: space-between; height: 250px; flex: 1 1 100%; word-wrap: break-word; }

/* Pagination Buttons */
.mentor-page-btn.active { background-color: #2b60da; color: white; }

/* Container utama fleksibel */
.main-container { flex: 1 0 auto; }
</style>

<div class="main-container container py-5">

  {{-- Hero Section --}}
  <div class="hero-section">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    <h1 class="hero-title-line1">Raih Pengalaman Seru & Menantang</h1>
    <h1 class="hero-title-line2">Magang di <span class="highlight">Diskominfotik Riau!</span></h1>
    <p class="hero-subtext">Yuk, Ikutan Magang Seru di Diskominfotik Provinsi Riau!</p>
  </div>

  {{-- Statistik --}}
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center p-4 h-100 hover-scale" style="background: linear-gradient(135deg, #e0f0ff, #ffffff);">
        <div class="icon-circle bg-primary mb-3"><i class="fas fa-users fa-2x text-white"></i></div>
        <div class="fs-2 fw-bold text-primary">{{ $totalParticipants }}</div>
        <div class="fw-semibold text-muted">Total Peserta</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center p-4 h-100 hover-scale" style="background: linear-gradient(135deg, #e6ffe6, #ffffff);">
        <div class="icon-circle bg-success mb-3"><i class="fas fa-graduation-cap fa-2x text-white"></i></div>
        <div class="fs-2 fw-bold text-success">{{ $totalMahasiswa }}</div>
        <div class="fw-semibold text-muted">Mahasiswa</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 text-center p-4 h-100 hover-scale" style="background: linear-gradient(135deg, #e6f7ff, #ffffff);">
        <div class="icon-circle bg-info mb-3"><i class="fas fa-user-graduate fa-2x text-white"></i></div>
        <div class="fs-2 fw-bold text-info">{{ $totalSiswa }}</div>
        <div class="fw-semibold text-muted">Siswa</div>
      </div>
    </div>
  </div>

  {{-- Posisi Tujuan + Dropdown Filter --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold">Posisi Tujuan</h5>
      <a href="{{ route('superadmin.mentor.create') }}" class="btn-add-mentor"><i class="fas fa-plus"></i> Tambah Mentor</a>
  </div>

  <div class="dropdown mb-4 dropdown-filter">
      <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownBidang" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-filter me-2"></i>{{ request('bidang') ?? 'Semua Bidang' }}
      </button>
      <ul class="dropdown-menu shadow border-0 rounded-3 p-2" aria-labelledby="dropdownBidang">
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('superadmin.dashboard') }}"><i class="fas fa-list text-primary"></i> Semua</a></li>
        @foreach(\App\Models\Mentor::BIDANG as $bid)
        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('superadmin.dashboard', ['bidang' => $bid]) }}"><i class="fas fa-briefcase text-primary"></i> {{ $bid }}</a></li>
        @endforeach
      </ul>
  </div>

  {{-- Mentor Cards --}}
  @php
      $mentorsPerPage = 6;
      $mentorChunks = $mentors->chunk($mentorsPerPage);
  @endphp

  @if($mentors->count())
  <div id="mentorPaginationWrapper">
      @foreach($mentorChunks as $pageIndex => $chunk)
      <div class="mentor-page {{ $pageIndex == 0 ? 'd-block' : 'd-none' }}" data-page="{{ $pageIndex }}">
          <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
              <div class="row g-4">
                  @foreach($chunk as $mentor)
                  <div class="col-md-4 d-flex">
                      <div class="card shadow-sm border-0 p-3 position-relative mentor-card w-100">
                          {{-- Dropdown actions --}}
                          <div class="dropdown position-absolute top-0 end-0 m-2">
                              <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                              <ul class="dropdown-menu dropdown-menu-end">
                                  <li><a class="dropdown-item" href="{{ route('superadmin.mentor.edit', $mentor) }}"><i class="fas fa-edit text-warning me-2"></i>Edit</a></li>
                                  <li>
                                      <form method="POST" action="{{ route('superadmin.mentor.destroy', $mentor) }}">
                                          @csrf @method('DELETE')
                                          <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin hapus mentor ini?')"><i class="fas fa-trash me-2"></i>Delete</button>
                                      </form>
                                  </li>
                              </ul>
                          </div>

                          {{-- Header --}}
                          <div class="d-flex align-items-center mb-2">
                              <img src="{{ $mentor->photo_path ? asset('storage/'.$mentor->photo_path) : asset('images/default-avatar.png') }}" width="50" class="rounded-circle me-3">
                              <div>
                                  <h6 class="mb-0 fw-bold">{{ $mentor->name }}</h6>
                                  <small class="text-muted">Mentor</small>
                              </div>
                          </div>

                          {{-- Info --}}
                          <div>
                              <p class="text-primary small mb-1">Posisi Magang</p>
                              <h5 class="fw-bold">{{ $mentor->bidang }}</h5>
                              <p class="text-muted mb-3">{{ $mentor->participants_count ?? 0 }} Peserta Magang</p>
                          </div>

                          {{-- Button --}}
                          <a href="{{ route('mentor.participants', $mentor->id) }}" class="btn w-100 text-white mt-auto" style="background: linear-gradient(90deg,#2b60da,#9fd3fb); border-radius:.6rem;">Lihat Detail</a>
                      </div>
                  </div>
                  @endforeach

                  {{-- Placeholder kosong --}}
                  @for($i = $chunk->count(); $i < $mentorsPerPage; $i++)
                  <div class="col-md-4 d-flex"><div class="card border-0 mentor-card w-100" style="background: transparent; box-shadow: none;"></div></div>
                  @endfor
              </div>
          </div>
      </div>
      @endforeach
  </div>

  {{-- Pagination --}}
  @if($mentorChunks->count() > 1)
  <div class="d-flex justify-content-center mt-3">
      @for($i = 0; $i < $mentorChunks->count(); $i++)
      <button class="btn btn-outline-primary mx-1 mentor-page-btn {{ $i == 0 ? 'active' : '' }}" data-page="{{ $i }}">{{ $i + 1 }}</button>
      @endfor
  </div>
  @endif

  <script>
  document.addEventListener('DOMContentLoaded', function () {
      const pageButtons = document.querySelectorAll('.mentor-page-btn');
      const pages = document.querySelectorAll('.mentor-page');
      pageButtons.forEach(btn => {
          btn.addEventListener('click', () => {
              const page = btn.getAttribute('data-page');
              pages.forEach(p => { p.classList.add('d-none'); p.classList.remove('d-block'); });
              pages[page].classList.remove('d-none'); pages[page].classList.add('d-block');
              pageButtons.forEach(b => b.classList.remove('active')); btn.classList.add('active');
          });
      });
  });
  </script>
  @else
    <div class="alert alert-light text-center shadow-sm">Mentor belum ditambahkan.</div>
  @endif
</div>

{{-- Gedung --}}
<div class="full-wrapper"><img src="{{ asset('images/gedung.png') }}" class="gedung-image"></div>

{{-- Footer --}}
<footer class="footer">
  <div class="container">
      <img src="{{ asset('images/kominputih.png') }}" alt="Logo Kominfo" class="footer-logo mb-3">
      <div class="row text-start">
          <div class="col-md-6 mb-4">
              <h5 class="fw-bold">Kominfo Provinsi Riau</h5>
              <p class="mb-1">Kementerian Komunikasi dan Informatika</p>
              <p class="mb-1">Jl. Diponegoro Nomor 24 A, Kota Pekanbaru, Provinsi Riau</p>
              <p>Email: <a href="mailto:diskominfotik@riau.go.id" class="text-white text-decoration-underline">diskominfotik@riau.go.id</a></p>
          </div>
          <div class="col-md-3 mb-4">
              <h6 class="fw-bold">Peserta</h6>
              <ul class="list-unstyled">
                  <li><a href="#" class="text-white">Highlight People</a></li>
                  <li><a href="#" class="text-white">Tambahkan</a></li>
                  <li><a href="#" class="text-white">Anu</a></li>
              </ul>
          </div>
          <div class="col-md-3 mb-4">
              <h6 class="fw-bold">Profil Peserta</h6>
              <ul class="list-unstyled">
                  <li><a href="#" class="text-white">Highlight People</a></li>
                  <li><a href="#" class="text-white">Highlight People</a></li>
                  <li><a href="#" class="text-white">Highlight People</a></li>
              </ul>
          </div>
      </div>
  </div>
  <div class="footer-bottom text-center">
      <div class="container d-flex flex-wrap justify-content-between text-white small">
          <div>
              <a href="#">Syarat Ketentuan</a>
              <a href="#">Kebijakan Privasi</a>
          </div>
          <div>© Magang Kominfo. All rights reserved.</div>
      </div>
  </div>
</footer>
@endsection
