<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar Peserta | Diskominfotik Riau</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  @include('partials.navbar')

  <div class="container my-5">
    <div class="row">
      <div class="col-12">
        <h1 class="text-center mb-4">Peserta Magang Diskominfotik Riau</h1>
        <p class="text-center text-muted mb-5">
          Kenali peserta magang yang sedang mengikuti program di Diskominfotik Riau
        </p>
      </div>
    </div>

    @php
      use App\Models\Participant;
      use Carbon\Carbon;

      $today = Carbon::today();

      // ambil filter dari request
      $search       = request()->query('search','');
      $genderFilter = request()->query('gender','semua');
      $statusFilter = request()->query('status','semua');

      // query peserta dasar
      $query = Participant::with('mentor');

      if($search){
          $query->where(function($q) use($search){
              $q->where('name','like',"%$search%")
                ->orWhere('email','like',"%$search%");
          });
      }
      if($genderFilter != 'semua'){
          $query->where('gender',$genderFilter);
      }

      // ambil semua data dulu
      $peserta = $query->get();

      // hitung total
      $totalPeserta   = $peserta->count();
      $totalMahasiswa = $peserta->where('type','Mahasiswa')->count();
      $totalSiswa     = $peserta->where('type','Siswa')->count();

      // tambahkan status untuk setiap peserta
      $peserta = $peserta->map(function($p) use($today){
          $start = Carbon::parse($p->start_date);
          $end   = Carbon::parse($p->end_date);

          if ($today->lt($start))       $p->status = 'Belum Mulai';
          elseif ($today->between($start,$end)) $p->status = 'Aktif';
          else                          $p->status = 'Selesai';

          return $p;
      });

      // filter status terakhir
      if($statusFilter != 'semua'){
          $peserta = $peserta->filter(fn($p)=> $p->status == $statusFilter);
      }
    @endphp

    <!-- Statistik -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fas fa-users fs-2 text-primary mb-2"></i>
            <h4 class="fw-bold">{{ $totalPeserta }}</h4>
            <p class="text-muted mb-0">Total Peserta</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fas fa-graduation-cap fs-2 text-success mb-2"></i>
            <h4 class="fw-bold">{{ $totalMahasiswa }}</h4>
            <p class="text-muted mb-0">Mahasiswa</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fas fa-user-graduate fs-2 text-info mb-2"></i>
            <h4 class="fw-bold">{{ $totalSiswa }}</h4>
            <p class="text-muted mb-0">Siswa</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-primary text-white">
        <h6 class="mb-0"><i class="fas fa-filter me-2"></i> Filter Pencarian</h6>
      </div>
      <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
          <!-- Status -->
          <div class="col-md-3">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select shadow-sm">
              <option value="semua" {{ $statusFilter=='semua'?'selected':'' }}>Semua</option>
              <option value="Belum Mulai" {{ $statusFilter=='Belum Mulai'?'selected':'' }}>Belum Mulai</option>
              <option value="Aktif" {{ $statusFilter=='Aktif'?'selected':'' }}>Aktif</option>
              <option value="Selesai" {{ $statusFilter=='Selesai'?'selected':'' }}>Selesai</option>
            </select>
          </div>
          <!-- Gender -->
          <div class="col-md-3">
            <label class="form-label fw-semibold">Gender</label>
            <select name="gender" class="form-select shadow-sm">
              <option value="semua" {{ $genderFilter=='semua'?'selected':'' }}>Semua</option>
              <option value="Laki-laki" {{ $genderFilter=='Laki-laki'?'selected':'' }}>Laki-laki</option>
              <option value="Perempuan" {{ $genderFilter=='Perempuan'?'selected':'' }}>Perempuan</option>
            </select>
          </div>
          <!-- Search -->
          <div class="col-md-4">
            <label class="form-label fw-semibold">Cari Peserta</label>
            <div class="input-group shadow-sm">
              <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
              <input type="text" name="search" class="form-control border-start-0" placeholder="Nama atau email..." value="{{ $search }}">
            </div>
          </div>
          <!-- Tombol -->
          <div class="col-md-2 text-end">
            <button type="submit" class="btn btn-primary w-100 shadow-sm mb-2">Terapkan</button>
            <a href="{{ url()->current() }}" class="btn btn-outline-secondary w-100 shadow-sm">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Peserta -->
    <div class="card shadow-sm border-0">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i> Daftar Peserta Magang</h5>
        <span class="badge bg-primary">{{ $peserta->count() }} Peserta</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jenis Kelamin</th>
                <th>Tipe</th>
                <th>Mentor</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($peserta as $p)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>
                  @if($p->gender == 'Laki-laki')
                    <span class="badge bg-primary"><i class="fas fa-mars me-1"></i>{{ $p->gender }}</span>
                  @else
                    <span class="badge bg-danger"><i class="fas fa-venus me-1"></i>{{ $p->gender }}</span>
                  @endif
                </td>
                <td>
                  @if($p->type == 'Mahasiswa')
                    <span class="badge bg-success"><i class="fas fa-user-graduate me-1"></i>{{ $p->type }}</span>
                  @else
                    <span class="badge bg-info"><i class="fas fa-school me-1"></i>{{ $p->type }}</span>
                  @endif
                </td>
                <td>{{ $p->mentor->name ?? '-' }}</td>
                <td>
                  @if($p->status == 'Aktif')
                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>{{ $p->status }}</span>
                  @elseif($p->status == 'Belum Mulai')
                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>{{ $p->status }}</span>
                  @else
                    <span class="badge bg-secondary"><i class="fas fa-flag-checkered me-1"></i>{{ $p->status }}</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center text-muted">Tidak ada peserta ditemukan.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
