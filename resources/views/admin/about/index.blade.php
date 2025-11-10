@extends('layout.appadmin')

@section('content')
<style>
    body {
        background: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .admin-header {
        background: #fff;
        padding: 30px 0;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .admin-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .admin-header .breadcrumb {
        background: none;
        padding: 0;
        margin: 8px 0 0 0;
        font-size: 0.9rem;
    }

    .admin-header .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
    }

    .admin-header .breadcrumb-item.active {
        color: #6c757d;
    }

    .admin-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px 50px;
    }

    .section-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .section-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .section-card-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.2rem;
    }

    .section-card-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-label .text-danger {
        color: #dc3545;
        margin-left: 3px;
    }

    .form-label .badge {
        font-size: 0.7rem;
        font-weight: 500;
        margin-left: 8px;
        padding: 3px 8px;
    }

    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .image-upload-wrapper {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        background: #f9fafb;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .image-upload-wrapper:hover {
        border-color: #667eea;
        background: #f0f4ff;
    }

    .image-upload-wrapper input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    .image-upload-icon {
        font-size: 2.5rem;
        color: #9ca3af;
        margin-bottom: 10px;
    }

    .image-upload-text {
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .image-upload-subtext {
        color: #9ca3af;
        font-size: 0.8rem;
    }

    .image-preview {
        margin-top: 15px;
        border-radius: 10px;
        overflow: hidden;
        max-width: 100%;
    }

    .image-preview img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 10px;
    }

    .current-image-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 10px;
        display: block;
        font-weight: 500;
    }

    .mission-list-group {
        margin-bottom: 15px;
    }

    .mission-item {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mission-item input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 5px;
        font-size: 0.95rem;
    }

    .mission-item input:focus {
        outline: none;
    }

    .mission-item .btn-remove {
        width: 35px;
        height: 35px;
        padding: 0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 2px solid #e9ecef;
        color: #dc3545;
        transition: all 0.3s ease;
    }

    .mission-item .btn-remove:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

    .btn-add-mission {
        width: 100%;
        padding: 12px;
        border: 2px dashed #d1d5db;
        background: #f9fafb;
        color: #667eea;
        border-radius: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-add-mission:hover {
        background: #f0f4ff;
        border-color: #667eea;
        color: #667eea;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #f0f0f0;
    }

    .btn-save {
        flex: 1;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        color: #fff;
    }

    .btn-cancel {
        padding: 14px 30px;
        background: #fff;
        color: #6c757d;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #f8f9fa;
        color: #495057;
        border-color: #dee2e6;
    }

    .form-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 6px;
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
    }

    .alert-danger {
        background: #fee;
        color: #dc3545;
    }

    @media (max-width: 768px) {
        .admin-header h1 {
            font-size: 1.4rem;
        }

        .section-card {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="admin-header">
    <div class="container">
        <h1><i class="fas fa-info-circle me-2"></i> Edit About Page</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">About Page</li>
            </ol>
        </nav>
    </div>
</div>

<div class="admin-content">
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Hero Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h2 class="section-card-title">Hero Section</h2>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">
                            Hero Title <span class="text-danger">*</span>
                            <span class="badge bg-info">Gunakan \n untuk baris baru</span>
                        </label>
                        <textarea name="hero_title" class="form-control" rows="3" required>{{ old('hero_title', $about->hero_title ?? '') }}</textarea>
                        <div class="form-text">Contoh: Selamat Datang di\nGenZys Technology</div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">Hero Description <span class="text-danger">*</span></label>
                        <textarea name="hero_description" class="form-control" rows="4" required>{{ old('hero_description', $about->hero_description ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Hero Images -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Hero Main Image</label>
                        @if(!empty($about->hero_image_main))
                            <span class="current-image-label">Current Image:</span>
                            <div class="image-preview mb-3">
                                <img src="{{ asset('storage/' . $about->hero_image_main) }}" alt="Current">
                            </div>
                        @endif
                        <div class="image-upload-wrapper">
                            <input type="file" name="hero_image_main" accept="image/*">
                            <div class="image-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="image-upload-text">Click to upload or drag and drop</div>
                            <div class="image-upload-subtext">PNG, JPG up to 2MB</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Hero Small Image 1</label>
                        @if(!empty($about->hero_image_sm1))
                            <span class="current-image-label">Current Image:</span>
                            <div class="image-preview mb-3">
                                <img src="{{ asset('storage/' . $about->hero_image_sm1) }}" alt="Current">
                            </div>
                        @endif
                        <div class="image-upload-wrapper">
                            <input type="file" name="hero_image_sm1" accept="image/*">
                            <div class="image-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="image-upload-text">Click to upload</div>
                            <div class="image-upload-subtext">PNG, JPG up to 2MB</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Hero Small Image 2</label>
                        @if(!empty($about->hero_image_sm2))
                            <span class="current-image-label">Current Image:</span>
                            <div class="image-preview mb-3">
                                <img src="{{ asset('storage/' . $about->hero_image_sm2) }}" alt="Current">
                            </div>
                        @endif
                        <div class="image-upload-wrapper">
                            <input type="file" name="hero_image_sm2" accept="image/*">
                            <div class="image-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="image-upload-text">Click to upload</div>
                            <div class="image-upload-subtext">PNG, JPG up to 2MB</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-icon">
                    <i class="fas fa-info"></i>
                </div>
                <h2 class="section-card-title">About Section</h2>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">About Badge <span class="text-danger">*</span></label>
                        <input type="text" name="about_badge" class="form-control" value="{{ old('about_badge', $about->about_badge ?? 'Tentang Kami') }}" required>
                        <div class="form-text">Teks kecil di atas judul (misal: "Tentang Kami")</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">About Title <span class="text-danger">*</span></label>
                        <input type="text" name="about_title" class="form-control" value="{{ old('about_title', $about->about_title ?? '') }}" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">About Description 1 <span class="text-danger">*</span></label>
                        <textarea name="about_description_1" class="form-control" rows="4" required>{{ old('about_description_1', $about->about_description_1 ?? '') }}</textarea>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">About Description 2</label>
                        <textarea name="about_description_2" class="form-control" rows="4">{{ old('about_description_2', $about->about_description_2 ?? '') }}</textarea>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">About Image</label>
                        @if(!empty($about->about_image))
                            <span class="current-image-label">Current Image:</span>
                            <div class="image-preview mb-3">
                                <img src="{{ asset('storage/' . $about->about_image) }}" alt="Current">
                            </div>
                        @endif
                        <div class="image-upload-wrapper">
                            <input type="file" name="about_image" accept="image/*">
                            <div class="image-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="image-upload-text">Click to upload or drag and drop</div>
                            <div class="image-upload-subtext">PNG, JPG up to 2MB</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vision & Mission Section -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-card-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h2 class="section-card-title">Vision & Mission</h2>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">Vision <span class="text-danger">*</span></label>
                        <textarea name="vision" class="form-control" rows="4" required>{{ old('vision', $about->vision ?? '') }}</textarea>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">Mission <span class="text-danger">*</span></label>
                        <div class="mission-list-group" id="missionList">
                            @if(is_array($about->mission ?? null) && count($about->mission) > 0)
                                @foreach($about->mission as $index => $missionItem)
                                <div class="mission-item">
                                    <span class="mission-number">{{ $index + 1 }}.</span>
                                    <input type="text" name="mission[]" class="form-control-plaintext" value="{{ $missionItem }}" required>
                                    <button type="button" class="btn btn-remove" onclick="removeMission(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                @endforeach
                            @else
                                <div class="mission-item">
                                    <span class="mission-number">1.</span>
                                    <input type="text" name="mission[]" class="form-control-plaintext" placeholder="Masukkan misi..." required>
                                    <button type="button" class="btn btn-remove" onclick="removeMission(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-add-mission" onclick="addMission()">
                            <i class="fas fa-plus"></i> Add Mission Item
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button type="submit" class="btn btn-save">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="{{ route('admin.about') }}" class="btn btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
function addMission() {
    const missionList = document.getElementById('missionList');
    const missionCount = missionList.children.length + 1;

    const missionItem = document.createElement('div');
    missionItem.className = 'mission-item';
    missionItem.innerHTML = `
        <span class="mission-number">${missionCount}.</span>
        <input type="text" name="mission[]" class="form-control-plaintext" placeholder="Masukkan misi..." required>
        <button type="button" class="btn btn-remove" onclick="removeMission(this)">
            <i class="fas fa-times"></i>
        </button>
    `;

    missionList.appendChild(missionItem);
    updateMissionNumbers();
}

function removeMission(button) {
    const missionList = document.getElementById('missionList');
    if (missionList.children.length > 1) {
        button.closest('.mission-item').remove();
        updateMissionNumbers();
    } else {
        alert('Minimal harus ada 1 item misi!');
    }
}

function updateMissionNumbers() {
    const missionItems = document.querySelectorAll('.mission-item');
    missionItems.forEach((item, index) => {
        item.querySelector('.mission-number').textContent = (index + 1) + '.';
    });
}

// Image preview functionality
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const wrapper = this.closest('.image-upload-wrapper');
            let preview = wrapper.nextElementSibling;

            if (!preview || !preview.classList.contains('image-preview')) {
                preview = document.createElement('div');
                preview.className = 'image-preview';
                wrapper.parentNode.insertBefore(preview, wrapper.nextSibling);
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection