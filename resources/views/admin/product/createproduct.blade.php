@extends('layout.appadmin')

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 0;
            margin-bottom: 40px;
            border-radius: 0 0 30px 30px;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }

        .page-header h2 {
            color: #fff;
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 8px 0 0 0;
            font-size: 0.95rem;
        }

        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
            margin-bottom: 40px;
        }

        .form-section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .feature-item {
            margin-bottom: 12px;
        }

        .feature-item .form-control {
            border-radius: 10px 0 0 10px;
        }

        .btn-remove-feature {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #fff;
            border: none;
            border-radius: 0 10px 10px 0;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .btn-remove-feature:hover {
            background: linear-gradient(135deg, #fee140 0%, #fa709a 100%);
            transform: scale(1.05);
        }

        .btn-add-feature {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add-feature:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            color: #fff;
        }

        .btn-secondary-custom {
            background: #6c757d;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-secondary-custom:hover {
            background: #5a6268;
            color: #fff;
            transform: translateY(-2px);
        }

        .image-preview {
            margin-top: 16px;
            padding: 16px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: center;
        }

        .image-preview img {
            max-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 30px 0;
            }

            .page-header h2 {
                font-size: 1.5rem;
            }

            .form-card {
                padding: 24px;
            }

            .btn-primary-custom,
            .btn-secondary-custom {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>

    <div class="page-header">
        <div class="container">
            <h2><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h2>
            <p>Lengkapi form di bawah untuk menambahkan produk baru</p>
        </div>
    </div>

    <div class="container pb-5">
        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Error!</strong> Ada masalah dengan input Anda:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Basic Information --}}
                <div class="form-section-title">
                    <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                </div>

                <div class="mb-4">
                    <label for="name" class="form-label">
                        Nama Produk <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name') }}" placeholder="Contoh: Custom Software Development"
                        required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">
                        Deskripsi Produk <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                        rows="6">{{ old('description') }}</textarea>
                    <small class="text-muted">Gunakan editor untuk memformat teks dengan bold, italic, list, dll.</small>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image Upload --}}
                <div class="form-section-title mt-5">
                    <i class="fas fa-image me-2"></i>Gambar Produk
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label">
                        Upload Gambar
                    </label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                        name="image" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="image-preview" style="display: none;"></div>
                </div>

                {{-- Features --}}
                <div class="form-section-title mt-5">
                    <i class="fas fa-star me-2"></i>Fitur Unggulan
                </div>

                <div id="featuresContainer">
                    <div class="input-group feature-item">
                        <input type="text" name="features[]" class="form-control"
                            placeholder="Contoh: Aplikasi berbasis web & mobile">
                        <button type="button" class="btn btn-remove-feature" onclick="removeFeature(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <button type="button" class="btn btn-add-feature" onclick="addFeature()">
                    <i class="fas fa-plus me-2"></i>Tambah Fitur
                </button>

                {{-- Status Produk --}}
                <div class="form-section-title" style="margin-top: 40px">
                    <i class="fas fa-toggle-on me-2"></i>Status Produk
                </div>

                <div class="form-check form-switch" style="margin-bottom: 40px">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">
                        Produk Aktif (tampilkan di website)
                    </label>
                </div>

                {{-- Submit Buttons --}}
                <div class="d-flex gap-3 mt-5 pt-4 border-top">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-2"></i>Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary-custom">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- CKEditor CDN -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
        // Initialize CKEditor
        document.addEventListener('DOMContentLoaded', function() {
            CKEDITOR.replace('description', {
                height: 300,
                toolbar: [{
                        name: 'document',
                        items: ['Source']
                    },
                    {
                        name: 'clipboard',
                        items: ['Undo', 'Redo']
                    },
                    {
                        name: 'basicstyles',
                        items: ['Bold', 'Italic', 'Underline', 'Strike']
                    },
                    {
                        name: 'paragraph',
                        items: ['NumberedList', 'BulletedList', '-', 'Blockquote']
                    },
                    {
                        name: 'links',
                        items: ['Link', 'Unlink']
                    },
                    {
                        name: 'styles',
                        items: ['Format', 'Font', 'FontSize']
                    },
                    {
                        name: 'colors',
                        items: ['TextColor', 'BGColor']
                    },
                    {
                        name: 'tools',
                        items: ['Maximize']
                    }
                ],
                // Tambahkan konfigurasi di bawah ini
                versionCheck: false
            });
        });

        // Add Feature Field
        function addFeature() {
            const container = document.getElementById('featuresContainer');
            const featureHtml = `
            <div class="input-group feature-item">
                <input type="text"
                       name="features[]"
                       class="form-control"
                       placeholder="Tambahkan fitur unggulan">
                <button type="button"
                        class="btn btn-remove-feature"
                        onclick="removeFeature(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
            container.insertAdjacentHTML('beforeend', featureHtml);
        }

        // Remove Feature Field
        function removeFeature(button) {
            const container = document.getElementById('featuresContainer');
            if (container.children.length > 1) {
                button.closest('.feature-item').remove();
            } else {
                alert('Minimal harus ada 1 field fitur!');
            }
        }

        // Image Preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <p class="text-muted mt-2 mb-0">Preview gambar yang akan diupload</p>
                `;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>

    <!-- Font Awesome -->
    @if (!isset($fontAwesomeLoaded))
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endif

@endsection
