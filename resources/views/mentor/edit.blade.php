@extends('layouts.app')
@section('title','Edit Mentor')

@section('content')
<style>
/* Hover tombol */
.btn-gradient {
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.btn-gradient:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

/* Foto mentor hover */
#photoPreview:hover {
    transform: scale(1.08);
    transition: transform 0.3s ease;
}
#photoPreview-container:hover #photoIcon {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1.1);
    transition: all 0.3s ease;
}

/* Cursor custom */
.cursor-pointer {
    cursor: pointer;
}

/* Floating label input */
.form-group {
    position: relative;
    margin-bottom: 1.5rem;
}
.form-control-custom {
    width: 100%;
    padding: 1rem 0.75rem 0.25rem 0.75rem;
    border-radius: 0.6rem;
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
    background-color: #fff;
}
.form-control-custom:focus {
    outline: none;
    border-color: #4e73df;
    box-shadow: 0 0 8px rgba(78, 115, 223, 0.25);
}
.form-control-custom:focus + label,
.form-control-custom:not(:placeholder-shown) + label {
    top: 0.2rem;
    left: 0.75rem;
    font-size: 0.85rem;
    color: #4e73df;
    font-weight: 500;
}
.form-group label {
    position: absolute;
    left: 0.75rem;
    top: 1rem;
    color: #6c757d;
    pointer-events: none;
    transition: all 0.3s ease;
    background: #f9f9f9;
    padding: 0 0.25rem;
}

/* Custom select */
.form-select-custom {
    width: 100%;
    padding: 1rem 0.75rem 0.25rem 0.75rem;
    border-radius: 0.6rem;
    border: 1px solid #ced4da;
    appearance: none;
    transition: all 0.3s ease;
    background: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gray"><path d="M4 6l4 4 4-4"/></svg>') no-repeat right 0.75rem center;
    background-size: 1rem 1rem;
}
.form-select-custom:focus {
    border-color: #4e73df;
    box-shadow: 0 0 8px rgba(78, 115, 223, 0.25);
    outline: none;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}
</style>

<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-lg rounded-5 p-5 w-100" style="max-width: 900px; border:none; background: #f9f9f9;">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h3 class="mb-0 fw-bold text-primary">Edit Mentor</h3>
            @php $backRoute = auth()->user()?->role === 'superadmin' ? 'superadmin.dashboard' : 'admin.dashboard'; @endphp
            <a href="{{ route($backRoute) }}" class="btn btn-outline-secondary btn-sm cursor-pointer">← Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">Ada kesalahan input. Silakan cek kembali.</div>
        @endif

        <form method="POST" action="{{ auth()->user()?->role === 'superadmin' ? route('superadmin.mentor.update',$mentor) : route('admin.mentor.update',$mentor) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row align-items-center">
                {{-- Kolom Foto --}}
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <label class="form-label fw-semibold d-block mb-3">Foto Mentor</label>
                    <div id="photoPreview-container" class="position-relative mx-auto cursor-pointer" style="width:160px; height:160px;">
                        <img id="photoPreview" src="{{ $mentor->photo_path ? asset('storage/'.$mentor->photo_path) : 'https://via.placeholder.com/150' }}" 
                             class="rounded-circle border border-primary shadow-sm" 
                             style="width:100%; height:100%; object-fit:cover; transition: transform 0.3s;">
                        <div id="photoIcon" class="position-absolute top-50 start-50 translate-middle text-primary" 
                             style="pointer-events:none; font-size:2rem; opacity:0.7;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" class="bi bi-camera" viewBox="0 0 16 16">
                              <path d="M10.5 4a.5.5 0 0 1 .5.5v1h1V4.5a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5H2a.5.5 0 0 1-.5-.5v-9A.5.5 0 0 1 2 4h1.5a.5.5 0 0 1 .5.5v1h1v-1a.5.5 0 0 1 .5-.5h5zM8 6.5A3.5 3.5 0 1 0 8 13a3.5 3.5 0 0 0 0-6.5z"/>
                            </svg>
                        </div>
                        <input type="file" name="photo" accept="image/*" 
                               class="form-control position-absolute top-0 start-0 w-100 h-100 opacity-0" 
                               onchange="previewPhoto(event)">
                    </div>
                    <div class="form-text mt-2 text-muted small">Klik foto untuk mengganti. Format: JPG/PNG/WebP, maks 2MB.</div>
                    @error('photo') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Kolom Input Text --}}
                <div class="col-md-8">
                    <div class="form-group">
                        <input type="text" name="name" value="{{ old('name',$mentor->name) }}" class="form-control-custom" placeholder=" " required>
                        <label>Nama</label>
                        @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" value="{{ old('email',$mentor->email) }}" class="form-control-custom" placeholder=" " required>
                        <label>Email</label>
                        @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <select name="bidang" class="form-select-custom" required>
                            <option value="" disabled selected></option>
                            @foreach($bidang as $b)
                                <option value="{{ $b }}" {{ old('bidang',$mentor->bidang)===$b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                        <label>Bidang</label>
                        @error('bidang') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-3">
                        <button class="btn flex-grow-1 btn-lg text-white" type="submit" 
                            style="background: linear-gradient(90deg,#3571c1,#5a8bd4); 
                                   border:none; 
                                   border-radius: 0.6rem; 
                                   box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
                                   transition: all 0.3s ease;">
                            Update
                        </button>                        
                        <a href="{{ route($backRoute) }}" class="btn btn-gradient flex-grow-1 btn-lg text-white" 
                           style="background: linear-gradient(90deg,#e74a3b,#c0392b); border:none;">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhoto(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('photoPreview');
        output.src = reader.result;

        const icon = document.getElementById('photoIcon');
        if(icon) icon.style.display = 'none';

        output.style.transform = 'scale(1.05)';
        setTimeout(() => { output.style.transform = 'scale(1)'; }, 300);
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
