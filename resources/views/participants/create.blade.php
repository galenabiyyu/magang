@extends('layouts.app')
@section('title','Tambah Peserta - '.$mentor->name)

@section('content')
<main class="py-4 mt-5" style="min-height:80vh; background-color:#f8f9fa;">
  <div class="container">

    <div class="card shadow-sm rounded-4 border-0 p-4">
      <h4 class="mb-4">Tambah Peserta Magang untuk {{ $mentor->name }}</h4>

      <form action="{{ route('mentor.participants.store', $mentor->id) }}" method="POST">
        @csrf

        <div class="row g-3">

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <!-- Jenis Kelamin -->
          <div class="col-md-6">
            <label class="form-label d-block">Jenis Kelamin</label>
            <div class="btn-group" role="group">
              <input type="radio" class="btn-check" name="gender" id="male" value="Laki-laki" autocomplete="off" checked>
              <label class="btn btn-outline-success" for="male">Laki-laki</label>

              <input type="radio" class="btn-check" name="gender" id="female" value="Perempuan" autocomplete="off">
              <label class="btn btn-outline-primary" for="female">Perempuan</label>
            </div>
          </div>

          <!-- Email -->
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <!-- Status / Jenis Peserta -->
          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="type" class="form-select" required>
              <option value="Mahasiswa">Mahasiswa</option>
              <option value="Siswa">Siswa</option>
              <option value="Umum">Umum</option>
            </select>
          </div>

          <!-- Tanggal Mulai -->
          <div class="col-md-6">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>

          <!-- Tanggal Selesai -->
          <div class="col-md-6">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>

          <!-- Asal Sekolah / Universitas -->
          <div class="col-12">
            <label class="form-label">Asal Sekolah / Universitas</label>
            <input type="text" name="school_or_university" class="form-control" required>
          </div>

        </div>

        <div class="d-flex justify-content-end mt-4">
          <a href="{{ route('mentor.participants', $mentor->id) }}" class="btn btn-secondary me-2">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>

      </form>
    </div>

  </div>
</main>
@endsection
