<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Magang Diskominfotik Riau</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
     html, body {
      height: 100vh;
      margin: 0;
      padding: 0;
      overflow: hidden; /* ✅ Tidak bisa di-scroll */
    }

    .hero-title {
      font-weight: 700;
      font-size: 3.8rem;
      color: #2b2b2b;
    }

    .hero-highlight {
      color: #0656acff;
    }

    .sub-text {
      text-align: center;
      font-weight: 700;
      color: #6c8ac9;
      font-size: 1.8rem;
      margin-top: 2.5rem;
    }

    .full-wrapper {
      width: 100vw;
      overflow-x: hidden;
      margin-left: calc(-50vw + 50%);
    }

    .gedung-image {
      display: block;
      width: 100vw;
      height: 500px;
      object-fit: fill;
    }

    
  </style>
</head>
<body>

  {{-- Navbar dipanggil dari partial --}}
  @include('partials.navbar')

  <!-- Hero Section -->
  <div class="text-center mt-5">
    <h1 class="hero-title">
      Raih Pengalaman Seru & Menantang<br>
      Magang di <span class="hero-highlight">Diskominfotik Riau!</span>
    </h1>
    <p class="sub-text">
      Yuk, Ikutan Magang Seru di Diskominfotik Provinsi Riau!
    </p>
  </div>

  <div class="full-wrapper">
    <img src="{{ asset('images/gedung.png') }}" alt="Gedung Diskominfotik" class="gedung-image">
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
