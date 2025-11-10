@extends('layout.appadmin')

@section('content')
<style>
    body {
        background: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .admin-header {
        background: #fff;
        padding: 25px 0;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .admin-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-header h1 i {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #4f9dff 0%, #005eff 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
    }

    .admin-header .breadcrumb {
        background: none;
        padding: 0;
        margin: 8px 0 0 0;
        font-size: 0.9rem;
    }

    .admin-header .breadcrumb-item a {
        color: #007bff;
        text-decoration: none;
    }

    .admin-header .breadcrumb-item.active {
        color: #6c757d;
    }

    .form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .form-card-header {
        background: linear-gradient(135deg, #4f9dff 0%, #005eff 100%);
        color: #fff;
        padding: 20px 30px;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .form-card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-label .text-danger {
        color: #dc3545;
    }

    .form-label .badge {
        font-size: 0.7rem;
        font-weight: 500;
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
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        font-size: 0.85rem;
        margin-top: 6px;
    }

    .form-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 6px;
        display: block;
    }

    /* Image Upload */
    .current-image {
        margin-bottom: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
    }

    .current-image img {
        max-width: 200px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .current-image-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 10px;
        display: block;
    }

    .image-warning {
        padding: 10px 15px;
        background: #e7f1ff;
        border: 1px solid #007bff;
        border-radius: 8px;
        color: #004085;
        font-size: 0.85rem;
        margin-bottom: 10px;
    }

    /* Toggle Switch */
    .form-check-input {
        width: 50px;
        height: 26px;
        cursor: pointer;
        border: 2px solid #dee2e6;
    }

    .form-check-input:checked {
        background-color: #007bff;
        border-color: #007bff;
    }

    .form-check-label {
        margin-left: 10px;
        font-weight: 500;
        color: #495057;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 2px solid #f0f0f0;
    }

    .btn-update {
        flex: 1;
        padding: 14px 32px;
        background: linear-gradient(135deg, #4f9dff 0%, #005eff 100%);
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

    .btn-update:hover {
        background: linear-gradient(135deg, #005eff 0%, #4f9dff 100%);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
    }

    .btn-cancel {
        padding: 14px 32px;
        background: #fff;
        color: #6c757d;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        background: #f8f9fa;
        color: #495057;
        border-color: #dee2e6;
    }

    /* Alert */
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

    /* CKEditor Custom */
    .ck-editor__editable {
        min-height: 300px;
        border-radius: 10px;
    }

    .ck.ck-editor__main > .ck-editor__editable {
        border: 2px solid #e9ecef !important;
        border-radius: 0 0 10px 10px !important;
    }

    .ck.ck-editor__main > .ck-editor__editable:focus {
        border-color: #007bff !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15) !important;
    }

    .ck.ck-toolbar {
        border: 2px solid #e9ecef !important;
        border-radius: 10px 10px 0 0 !important;
        background: #f8f9fa !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-header h1 {
            font-size: 1.3rem;
        }

        .form-card-body {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-update,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="admin-header">
    <div class="container">
        <h1>
            <i class="fas fa-edit"></i>
            Edit Produk
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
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

            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-box me-2"></i> Form Edit Produk
                </div>
                <div class="form-card-body">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- NAMA PRODUK --}}
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $product->name) }}"
                                   placeholder="Masukkan nama produk"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text">Slug akan otomatis dibuat dari nama produk</small>
                        </div>

                        {{-- KATEGORI --}}
                        <div class="form-group">
                            <label for="category" class="form-label">
                                Kategori
                            </label>
                            <input type="text"
                                   class="form-control @error('category') is-invalid @enderror"
                                   id="category"
                                   name="category"
                                   value="{{ old('category', $product->category) }}"
                                   placeholder="Contoh: Software Development, Digital Solutions">
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text">Kategori produk untuk pengelompokan</small>
                        </div>

                        {{-- DESKRIPSI DENGAN CKEDITOR --}}
                        <div class="form-group">
                            <label for="description" class="form-label">
                                Deskripsi Produk <span class="text-danger">*</span>
                                <span class="badge bg-info">Rich Text Editor</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description"
                                      name="description"
                                      required>{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text">Gunakan editor untuk memformat teks dengan bold, italic, list, dll.</small>
                        </div>

                        {{-- FITUR-FITUR --}}
                        <div class="form-group">
                            <label for="features" class="form-label">
                                Fitur-fitur Produk
                                <span class="badge bg-secondary">Optional</span>
                            </label>
                            <textarea class="form-control @error('features') is-invalid @enderror"
                                      id="features"
                                      name="features"
                                      rows="6"
                                      placeholder="Fleksibilitas Tinggi & Mudah Dikembangkan
Desain UI/UX interaktif untuk pengalaman pengguna yang intuitif
Optimasi SEO untuk meningkatkan visibilitas digital">{{ old('features', is_array($product->features) ? implode("\n", $product->features) : (is_string($product->features) ? implode("\n", json_decode($product->features, true) ?? []) : '')) }}</textarea>
                            @error('features')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text"><i class="fas fa-info-circle"></i> Tulis satu fitur per baris. Max 3 fitur pertama akan ditampilkan di card produk.</small>
                        </div>

                        {{-- GAMBAR PRODUK --}}
                        <div class="form-group">
                            <label for="image" class="form-label">
                                Gambar Produk
                                <span class="badge bg-secondary">Optional</span>
                            </label>

                            @if(!empty($product->image))
                                <div class="current-image">
                                    <span class="current-image-label"><i class="fas fa-image"></i> Gambar saat ini:</span>
                                    @php
                                        $imagePath = 'storage/' . $product->image;
                                    @endphp

                                    @if(file_exists(public_path($imagePath)))
                                        <img src="{{ asset($imagePath) }}"
                                             alt="{{ $product->name }}"
                                             class="d-block">
                                    @else
                                        <div class="image-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            File gambar tidak ditemukan di folder <code>public/storage</code>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <input type="file"
                                   class="form-control @error('image') is-invalid @enderror"
                                   id="image"
                                   name="image"
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text">
                                <i class="fas fa-info-circle"></i>
                                Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi ukuran: 800x600px
                            </small>
                        </div>

                        {{-- URUTAN & STATUS --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order" class="form-label">
                                        Urutan Tampil
                                    </label>
                                    <input type="number"
                                           class="form-control @error('order') is-invalid @enderror"
                                           id="order"
                                           name="order"
                                           value="{{ old('order', $product->order) }}"
                                           min="0">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text">Angka lebih kecil akan tampil lebih dulu</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Status Publikasi</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="is_active"
                                               name="is_active"
                                               value="1"
                                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            <i class="fas fa-toggle-on text-success"></i> Aktif (tampil di website client)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- META SEO (Optional) --}}
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-search"></i> SEO Meta Tags
                                <span class="badge bg-secondary">Optional</span>
                            </label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meta_title" class="form-label small">Meta Title</label>
                                    <input type="text"
                                           class="form-control"
                                           id="meta_title"
                                           name="meta_title"
                                           value="{{ old('meta_title', $product->meta_title) }}"
                                           placeholder="Judul untuk SEO">
                                    <small class="form-text">Max 60 karakter</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meta_keywords" class="form-label small">Meta Keywords</label>
                                    <input type="text"
                                           class="form-control"
                                           id="meta_keywords"
                                           name="meta_keywords"
                                           value="{{ old('meta_keywords', $product->meta_keywords) }}"
                                           placeholder="keyword1, keyword2, keyword3">
                                    <small class="form-text">Pisahkan dengan koma</small>
                                </div>
                                <div class="col-md-12">
                                    <label for="meta_description" class="form-label small">Meta Description</label>
                                    <textarea class="form-control"
                                              id="meta_description"
                                              name="meta_description"
                                              rows="2"
                                              placeholder="Deskripsi singkat untuk mesin pencari">{{ old('meta_description', $product->meta_description) }}</textarea>
                                    <small class="form-text">Max 160 karakter</small>
                                </div>
                            </div>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="action-buttons">
                            <button type="submit" class="btn-update">
                                <i class="fas fa-save"></i> Update Produk
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

<script>
    // Initialize CKEditor
    ClassicEditor
        .create(document.querySelector('#description'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'blockQuote', 'insertTable', '|',
                    'undo', 'redo'
                ]
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            language: 'id',
            placeholder: 'Tulis deskripsi produk di sini...',
        })
        .then(editor => {
            console.log('CKEditor initialized successfully');

            // Adjust height
            editor.editing.view.change(writer => {
                writer.setStyle('min-height', '300px', editor.editing.view.document.getRoot());
            });
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('div');
                preview.className = 'current-image mt-3';
                preview.innerHTML = `
                    <span class="current-image-label"><i class="fas fa-eye"></i> Preview gambar baru:</span>
                    <img src="${e.target.result}" alt="Preview" class="d-block" style="max-width: 200px; border-radius: 8px;">
                `;

                const existingPreview = document.querySelector('.current-image + .current-image');
                if (existingPreview) {
                    existingPreview.remove();
                }

                e.target.closest('.form-group').querySelector('.form-control').insertAdjacentElement('afterend', preview);
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection