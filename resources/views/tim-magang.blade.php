<!-- resources/views/tim-magang.blade.php -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tim Magang | Diskominfotik Riau</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      min-height: 100vh;
      overflow-x: hidden; /* cegah scroll horizontal */
      overflow-y: auto;   /* izinkan scroll vertikal */
      margin: 0;
      padding: 0;
    }
    .hero-img {
      max-width: 100%;
      height: auto;
    }
    .hero-section {
      padding: 40px 0;
      text-align: center;
      background-color: #f8f9fa;
    }

    .card {
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .progress {
      background-color: #e9ecef;
    }
    .progress-bar {
      transition: width 0.6s ease;
    }
  </style>
</head>
<body>

  {{-- Navbar dipanggil dari partial --}}
  @include('partials.navbar')

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <h1 class="text-center mb-5">Tim Magang Diskominfotik Riau</h1>
            <p class="text-center text-muted mb-5">
              Kenali tim mentor profesional yang akan membimbing Anda selama program magang
            </p>
          </div>
        </div>

        @php
            use App\Models\Mentor;
            use App\Models\Participant;

            $mentors = Mentor::withCount('participants')->get();
            $totalMentor = $mentors->count();
            $totalParticipants = Participant::count();

            // Bidang unik yang dipilih mentor
            $bidangTerpilih = $mentors->pluck('bidang')->unique();
            $totalBidangTerpilih = $bidangTerpilih->count();
        @endphp

        <!-- Statistik -->
        <div class="row mb-5">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
              <div class="card-body">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                  <i class="fas fa-chalkboard-teacher text-primary fs-4"></i>
                </div>
                <h4 class="fw-bold text-primary">{{ $totalMentor }}</h4>
                <p class="text-muted mb-0">Total Mentor</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
              <div class="card-body">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                  <i class="fas fa-users text-success fs-4"></i>
                </div>
                <h4 class="fw-bold text-success">{{ $totalParticipants }}</h4>
                <p class="text-muted mb-0">Total Peserta Dibimbing</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center">
              <div class="card-body">
                <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                  <i class="fas fa-award text-info fs-4"></i>
                </div>
                <h4 class="fw-bold text-info">{{ $totalBidangTerpilih }}</h4>
                <p class="text-muted mb-0">Bidang Keahlian</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Daftar Mentor -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
          @foreach($mentors as $mentor)
          <div class="col">
            <div class="card h-100 shadow-sm text-center border-0">
              <div class="card-body">
                {{-- Foto atau Avatar --}}
                <div class="mb-3">
                  @if($mentor->photo_path)
                    <img src="{{ asset('storage/'.$mentor->photo_path) }}" 
                         alt="{{ $mentor->name }}" 
                         class="rounded-circle" 
                         style="width:100px; height:100px; object-fit:cover;">
                  @else
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width:100px; height:100px;">
                      <i class="fas fa-user text-primary fs-1"></i>
                    </div>
                  @endif
                </div>

                {{-- Nama & Email --}}
                <h5 class="fw-bold">{{ $mentor->name }}</h5>
                <p class="text-muted mb-2">{{ $mentor->email }}</p>

                {{-- Bidang --}}
                <span class="badge bg-primary mb-3">{{ $mentor->bidang }}</span>

                {{-- Info Peserta & Status --}}
                <div class="d-flex justify-content-center align-items-center mb-3">
                  <div class="me-3">
                    <i class="fas fa-users text-success me-1"></i>
                    <small class="text-muted">{{ $mentor->participants_count ?? 0 }} Peserta</small>
                  </div>
                  <div>
                    <i class="fas fa-star text-warning me-1"></i>
                    <small class="text-muted">Aktif</small>
                  </div>
                </div>

                {{-- Progress Kapasitas --}}
                <div class="progress mb-2" style="height: 6px;">
                  <div class="progress-bar bg-success" 
                       style="width: {{ min(($mentor->participants_count ?? 0) * 20, 100) }}%">
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>

      </div>

      <!-- Keunggulan -->
      <div class="row mt-5">
        <div class="col-12">
          <h2 class="text-center mb-4">Keunggulan Tim Mentor Kami</h2>
        </div>
        <div class="col-md-3 mb-4">
          <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
              <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                <i class="fas fa-graduation-cap text-primary fs-4"></i>
              </div>
              <h6 class="card-title">Berpengalaman</h6>
              <p class="card-text small">
                Mentor dengan pengalaman kerja minimal 5 tahun di bidang TIK
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-4">
          <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
              <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                <i class="fas fa-certificate text-success fs-4"></i>
              </div>
              <h6 class="card-title">Bersertifikat</h6>
              <p class="card-text small">
                Memiliki sertifikat kompetensi dan pelatihan terkini
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-4">
          <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
              <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                <i class="fas fa-heart text-info fs-4"></i>
              </div>
              <h6 class="card-title">Peduli</h6>
              <p class="card-text small">
                Memberikan perhatian penuh dan bimbingan personal
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-4">
          <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
              <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                <i class="fas fa-lightbulb text-warning fs-4"></i>
              </div>
              <h6 class="card-title">Inovatif</h6>
              <p class="card-text small">
                Menggunakan metode pembelajaran yang modern dan efektif
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
