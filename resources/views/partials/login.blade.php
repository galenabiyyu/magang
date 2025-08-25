{{-- resources/views/partials/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Diskominfotik Riau')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    .navbar {
      padding-top: 0.75rem;
      padding-bottom: 0.75rem;
    }

    .btn-outline-secondary {
      border-color: #6c757d;
      color: #6c757d;
      background-color: transparent;
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    .btn-outline-secondary:hover {
      background-color: #6c757d;
      color: #fff;
      border-color: #6c757d;
    }

    .btn-primary {
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .hover-shadow:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }

    .border-dashed {
        border: 2px dashed #ced4da !important;
    }

    .form-label {
      font-weight: 500;
    }

    /* Modal & Form */
    .modal-content {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 1rem;
    }
    .modal-content:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.2);
    }
    .input-group-text {
      border-right: 0;
      background-color: #f1f3f5;
    }
    .form-control {
      border-left: 0;
    }
    .modal-footer .btn {
      border-radius: 50px;
      font-weight: 500;
    }

    /* Form container for login / tambah mentor */
    .form-container {
      max-width: 600px;
      margin: 40px auto;
      padding: 30px;
      background-color: #fff;
      border-radius: 1rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body>

{{-- Navbar login --}}
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container-fluid px-3">
    <a class="navbar-brand d-flex align-items-center ps-0" href="{{ url('/') }}">
      <img src="{{ asset('images/komin.jpg') }}" alt="Logo" width="180" class="me-2">
    </a>
  </div>
</nav>

<main>
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
