@extends('layouts.app')
@section('title','Peserta Mentor - '.$mentor['name'])

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        @if(!empty($mentor['photo']))
            <img src="{{ $mentor['photo'] }}" class="rounded-circle me-3" width="80" height="80">
        @endif
        <div>
            <h4 class="mb-0">{{ $mentor['name'] }}</h4>
            <small>{{ $mentor['field'] }}</small>
        </div>
    </div>

    <h5>Peserta Magang</h5>
    <ul class="list-group mb-3">
        @forelse($participants as $p)
            <li class="list-group-item">{{ $p['name'] }} - {{ $p['email'] }}</li>
        @empty
            <li class="list-group-item">Belum ada peserta.</li>
        @endforelse
    </ul>

    <h5>Tambah Peserta</h5>
    <form action="{{ route('mentor.participants.add', $index) }}" method="POST">
        @csrf
        <div class="mb-2">
            <input type="text" name="name" placeholder="Nama peserta" class="form-control" required>
        </div>
        <div class="mb-2">
            <input type="email" name="email" placeholder="Email peserta" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>
</div>
@endsection
