<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title') | Diskominfotik Riau</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    html, body {
      background-color: #fff;
      padding-top: 30px;
      margin: 0;
      overflow-x: hidden !important; /* fix supaya ga scroll horizontal */
      width: 100%;
      max-width: 100%;
    }
    .navbar-fixed-top {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      z-index: 1030;
      background-color: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .btn-gradient {
      background: linear-gradient(to right, #2b60da, #5c9ad6, #c1e5ff);
      color: #fff; font-weight: 600;
      border-radius: 10px; border: none;
      padding: 6px 16px;
    }
    .btn-gradient i { margin-right: 5px; }
    .btn-outline-danger {
      border-color: #dc3545; color: #dc3545;
      background-color: transparent;
    }
    .btn-outline-danger:hover {
      background-color: #dc3545; color: #fff;
    }
    footer.footer {
      background-color: #003366;
      color: white;
      padding: 3rem 0 0;
      width: 100%;
    }
    .footer-bottom {
      background-color: #001f33;
      padding: 1rem 0;
      width: 100%;
      margin-bottom: -23px;
    }
  </style>
</head>
<body>
  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-fixed-top">
    <div class="container-fluid px-4">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('superadmin.dashboard') }}">
        <img src="{{ asset('images/komin.jpg') }}" alt="Kominfo" width="180" height="60">
      </a>
      <div class="ms-auto d-flex align-items-center">
        <a href="{{ route('superadmin.admin.index') }}" class="btn btn-gradient me-3 d-flex align-items-center">
          <i class="fas fa-user-plus"></i> Admin
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
          @csrf
          <button type="submit" class="btn btn-outline-danger d-flex align-items-center" title="Logout">
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </nav>

  <main>
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
