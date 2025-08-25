@extends('partials.login')
@section('title','Edit Admin')

@section('content')
<div class="container py-4">
  <h4>Edit Admin</h4>

  @if ($errors->any())
    <div class="alert alert-danger">Ada kesalahan input. Silakan cek kembali.</div>
  @endif

  <form method="POST" action="{{ route('superadmin.admin.update',$admin->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="name" class="form-control" value="{{ old('name',$admin->name) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email',$admin->email) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password (isi jika ingin ganti)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <button class="btn btn-primary" type="submit">Update</button>
    <a href="{{ route('superadmin.admin.index') }}" class="btn btn-light">Batal</a>
  </form>
</div>
@endsection
