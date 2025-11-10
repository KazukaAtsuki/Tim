@extends('layout.appadmin')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Halaman About</h2>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Ada beberapa masalah dengan input Anda:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
        @csrf
        @method('PUT')

        {{-- HERO SECTION --}}
        <h5 class="mb-3 text-primary fw-bold">Bagian Hero Section</h5>
        <div class="mb-3">
            <label for="hero_title" class="form-label">Judul Hero</label>
            <input type="text" name="hero_title" id="hero_title" class="form-control @error('hero_title') is-invalid @enderror" value="{{ old('hero_title', $about->hero_title) }}" required>
            @error('hero_title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Gunakan \n untuk membuat baris baru</small>
        </div>

        <div class="mb-3">
            <label for="hero_description" class="form-label">Deskripsi Hero</label>
            <textarea name="hero_description" id="hero_description" rows="3" class="form-control @error('hero_description') is-invalid @enderror" required>{{ old('hero_description', $about->hero_description) }}</textarea>
            @error('hero_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="hero_image_main" class="form-label">Gambar Utama Hero</label>
                <input type="file" name="hero_image_main" id="hero_image_main" class="form-control @error('hero_image_main') is-invalid @enderror" accept="image/*">
                @error('hero_image_main')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($about->hero_image_main)
                    <img src="{{ asset('storage/' . $about->hero_image_main) }}" alt="Hero Main" class="mt-2 rounded" width="150">
                    <p class="text-muted small mt-1">Gambar saat ini</p>
                @else
                    <p class="text-muted small mt-1">Belum ada gambar</p>
                @endif
            </div>
            <div class="col-md-4 mb-3">
                <label for="hero_image_sm1" class="form-label">Gambar Kecil 1</label>
                <input type="file" name="hero_image_sm1" id="hero_image_sm1" class="form-control @error('hero_image_sm1') is-invalid @enderror" accept="image/*">
                @error('hero_image_sm1')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($about->hero_image_sm1)
                    <img src="{{ asset('storage/' . $about->hero_image_sm1) }}" alt="Hero Sm1" class="mt-2 rounded" width="150">
                    <p class="text-muted small mt-1">Gambar saat ini</p>
                @else
                    <p class="text-muted small mt-1">Belum ada gambar</p>
                @endif
            </div>
            <div class="col-md-4 mb-3">
                <label for="hero_image_sm2" class="form-label">Gambar Kecil 2</label>
                <input type="file" name="hero_image_sm2" id="hero_image_sm2" class="form-control @error('hero_image_sm2') is-invalid @enderror" accept="image/*">
                @error('hero_image_sm2')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($about->hero_image_sm2)
                    <img src="{{ asset('storage/' . $about->hero_image_sm2) }}" alt="Hero Sm2" class="mt-2 rounded" width="150">
                    <p class="text-muted small mt-1">Gambar saat ini</p>
                @else
                    <p class="text-muted small mt-1">Belum ada gambar</p>
                @endif
            </div>
        </div>

        <hr class="my-4">

        {{-- ABOUT SECTION --}}
        <h5 class="mb-3 text-primary fw-bold">Bagian Tentang Kami</h5>

        <div class="mb-3">
            <label for="about_badge" class="form-label">Badge Tentang Kami</label>
            <input type="text" name="about_badge" id="about_badge" class="form-control @error('about_badge') is-invalid @enderror" value="{{ old('about_badge', $about->about_badge) }}" required maxlength="100">
            @error('about_badge')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="about_title" class="form-label">Judul Tentang Kami</label>
            <input type="text" name="about_title" id="about_title" class="form-control @error('about_title') is-invalid @enderror" value="{{ old('about_title', $about->about_title) }}" required>
            @error('about_title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="about_description_1" class="form-label">Deskripsi 1</label>
            <textarea name="about_description_1" id="about_description_1" rows="3" class="form-control @error('about_description_1') is-invalid @enderror" required>{{ old('about_description_1', $about->about_description_1) }}</textarea>
            @error('about_description_1')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="about_description_2" class="form-label">Deskripsi 2</label>
            <textarea name="about_description_2" id="about_description_2" rows="3" class="form-control @error('about_description_2') is-invalid @enderror" required>{{ old('about_description_2', $about->about_description_2) }}</textarea>
            @error('about_description_2')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="about_image" class="form-label">Gambar Tentang Kami</label>
            <input type="file" name="about_image" id="about_image" class="form-control @error('about_image') is-invalid @enderror" accept="image/*">
            @error('about_image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if($about->about_image)
                <img src="{{ asset('storage/' . $about->about_image) }}" alt="About Image" class="mt-2 rounded" width="150">
                <p class="text-muted small mt-1">Gambar saat ini</p>
            @else
                <p class="text-muted small mt-1">Belum ada gambar</p>
            @endif
        </div>

        <hr class="my-4">

        {{-- VISI MISI --}}
        <h5 class="mb-3 text-primary fw-bold">Visi & Misi</h5>
        <div class="mb-3">
            <label for="vision" class="form-label">Visi</label>
            <textarea name="vision" id="vision" rows="2" class="form-control @error('vision') is-invalid @enderror" required>{{ old('vision', $about->vision) }}</textarea>
            @error('vision')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="mission" class="form-label">Misi (Pisahkan dengan baris baru)</label>
            <textarea name="mission" id="mission" rows="5" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', is_array($about->mission) ? implode("\n", $about->mission) : $about->mission) }}</textarea>
            @error('mission')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Setiap baris akan menjadi satu poin misi</small>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $about->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktifkan Halaman</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i>Simpan Perubahan
            </button>
            <a href="{{ url('/about') }}" class="btn btn-secondary px-4" target="_blank">
                <i class="fas fa-eye me-2"></i>Preview Halaman
            </a>
        </div>
    </form>
</div>

<style>
    .card {
        border: none;
        border-radius: 15px;
    }
    .form-label {
        font-weight: 600;
        color: #495057;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
</style>
@endsection