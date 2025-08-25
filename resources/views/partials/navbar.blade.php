<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Diskominfotik Riau')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
   .btn-login-custom {
      background: linear-gradient(to right, #407BDB, #a3d0ff);
      color: white;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      padding: 6px 16px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease-in-out;
    }

    .btn-login-custom:hover {
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
      transform: translateY(-1px);
    }

    .btn-login-custom i {
      margin-right: 6px;
    }
    
    .nav-link.active {
      color: #407BDB !important;
      font-weight: 600;
    }
    
    .nav-link:hover {
      color: #407BDB !important;
    }
    
    .btn-outline-secondary {
      border-color: #6c757d;
      color: #6c757d;
      background-color: transparent;
      transition: all 0.3s ease;
    }
    .btn-outline-secondary:hover {
      background-color: #6c757d;
      color: #fff;
      border-color: #6c757d;
    }

    /* Tambahan untuk kompensasi navbar fixed */
    body {
      padding-top: 80px; /* sesuaikan dengan tinggi navbar */
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center ps-0" href="{{ url('/') }}">
      <img src="{{ asset('images/komin.jpg') }}" alt="Logo" width="180" height="60" class="me-2">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav me-3">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('tim-magang') ? 'active' : '' }}" href="{{ route('tim-magang') }}">Tim Magang</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('daftar-peserta') ? 'active' : '' }}" href="{{ route('daftar-peserta') }}">Peserta</a></li>
      </ul>

      <a href="{{ route('login') }}" class="btn btn-login-custom">
        <i class="fas fa-user"></i> LOGIN
      </a>
    </div>
  </div>
</nav>


<main class="container mt-4">
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
