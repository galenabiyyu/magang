@extends('partials.login')
@section('title','Tambah Admin')

@section('content')

<style>
  .form-wrapper {
    max-width: 500px;
    margin: 50px auto;
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
  }

  .form-control {
    background-color: #f0f4ff;
    border: none;
    border-radius: 12px;
    padding: 12px;
    font-size: 1rem;
  }

  .form-control:focus {
    box-shadow: none;
    border: 1px solid #2b60da;
    background-color: #eef3ff;
  }

  .btn-gradient {
    background: linear-gradient(to right, #2b60da, #5c9ad6, #c1e5ff);
    color: white;
    font-weight: 600;
    padding: 10px;
    border: none;
    border-radius: 12px;
    width: 100%;
  }

  footer.footer {
    margin-top: 80px;
    padding: 20px 0;
    text-align: center;
    color: #888;
    font-size: 0.9rem;
  }
</style>

<div class="container">
  <div class="form-wrapper">
    <h4 class="text-center fw-bold mb-4">Tambah Akun Admin</h4>
  

  @if ($errors->any())
    <div class="alert alert-danger">Ada kesalahan input. Silakan cek kembali.</div>
  @endif

  <form method="POST" action="{{ route('superadmin.admin.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name') }}" placeholder="Username" required required>
      @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
             value="{{ old('email') }}" placeholder="Email" required>
      @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Passwoard"required>
      @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('superadmin.admin.index') }}" class="btn btn-light">Batal</a>
  </form>
</div>
</div>

<footer class="footer">
  © Magang Kominfo. All rights reserved.
</footer>
@endsection
