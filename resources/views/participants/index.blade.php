@extends('layouts.app')
@section('title','Peserta Mentor '.$mentor->name)

@section('content')
<main class="py-4 mt-5" style="min-height:80vh; background-color:#f8f9fa;">
  <div class="container">

    <!-- Card Mentor -->
    <div class="card shadow-sm rounded-4 border-0 mb-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <!-- Kiri: Foto + Info -->
          <div class="d-flex align-items-center">
            <div class="me-3">
              @if($mentor->photo_path)
                <img src="{{ asset('storage/'.$mentor->photo_path) }}" 
                     class="rounded-circle border shadow-sm" 
                     alt="Foto {{ $mentor->name }}" 
                     width="100" height="100" style="object-fit: cover;">
              @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($mentor->name) }}&size=100" 
                     class="rounded-circle border shadow-sm" 
                     alt="Foto Default">
              @endif
            </div>
            <div>
              <h4 class="fw-bold mb-1">{{ $mentor->name }}</h4>
              <p class="text-muted mb-0">Mentor</p>
            </div>
          </div>

          <!-- Badge Status -->
          <div class="text-end">
            <p class="text-muted small mt-2 mb-0">
              {{ count($participants) }} Peserta Magang
            </p>
          </div>
        </div>

        <!-- Bidang -->
        <div class="mt-4">
          <h5 class="fw-bold">Bidang {{ $mentor->bidang }}</h5>
          <p class="text-primary mb-1">Posisi Magang</p>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-start mt-4">
          <a href="{{ route('mentor.participants.create', $mentor->id) }}" 
             class="btn btn-outline-primary rounded-3 px-4">
             <i class="fa-solid fa-user-plus me-2"></i> Tambah Peserta
          </a>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0 fw-bold text-dark">Daftar Peserta</h5>
      <div class="dropdown">
        @php $currentFilter = request()->query('filter','semua'); @endphp
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
          @switch($currentFilter)
              @case('aktif') Aktif @break
              @case('belum_mulai') Belum Mulai @break
              @case('selesai') Selesai @break
              @default Semua
          @endswitch
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ url('/mentor/'.$mentor->id.'/participants') }}">Semua</a></li>
          <li><a class="dropdown-item" href="{{ url('/mentor/'.$mentor->id.'/participants?filter=aktif') }}">Aktif</a></li>
          <li><a class="dropdown-item" href="{{ url('/mentor/'.$mentor->id.'/participants?filter=belum_mulai') }}">Belum Mulai</a></li>
          <li><a class="dropdown-item" href="{{ url('/mentor/'.$mentor->id.'/participants?filter=selesai') }}">Selesai</a></li>
        </ul>
      </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
      <div id="success-alert" class="alert alert-success rounded-3 shadow-sm">{{ session('success') }}</div>
      <script>
        setTimeout(function() {
          const alert = document.getElementById('success-alert');
          if(alert){
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
          }
        }, 1000);
      </script>
    @endif

    <!-- Table Peserta -->
    <div class="card shadow-sm rounded-4 border-0">
      <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Jenis Peserta</th>
              <th>Jenis Kelamin</th>
              <th>Asal</th>
              <th>Periode</th>
              <th>Status</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @php $today = \Carbon\Carbon::today(); $no=1; @endphp
            @foreach($participants as $p)
              @php
                $start = \Carbon\Carbon::parse($p->start_date);
                $end = \Carbon\Carbon::parse($p->end_date);
                if($today->lt($start)) $status='belum_mulai';
                elseif($today->between($start,$end)) $status='aktif';
                else $status='selesai';
              @endphp

              @if($currentFilter==='semua' || $currentFilter===$status)
              <tr>
                <td class="fw-bold text-primary">{{ $no++ }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>
                  <span class="badge {{ $p->type==='Mahasiswa'?'bg-info text-dark':'bg-primary' }}">
                    {{ $p->type }}
                  </span>
                </td>
                <td>{{ $p->gender }}</td>
                <td>{{ $p->school_or_university }}</td>
                <td>{{ $start->format('d/m/Y') }} - {{ $end->format('d/m/Y') }}</td>
                <td>
                  @if($status==='belum_mulai')
                    <span class="badge bg-secondary">Belum Mulai</span>
                  @elseif($status==='aktif')
                    <span class="badge bg-success">Aktif</span>
                  @else
                    <span class="badge bg-danger">Selesai</span>
                  @endif
                </td>
                <td class="text-center">
                  <a href="{{ route('mentor.participants.edit',[$mentor->id,$p->id]) }}" 
                     class="btn btn-sm btn-outline-primary me-1" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  <form action="{{ route('mentor.participants.destroy',[$mentor->id,$p->id]) }}" 
                        method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" 
                            onclick="return confirm('Yakin ingin menghapus peserta ini?')" 
                            title="Hapus">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
@endsection
