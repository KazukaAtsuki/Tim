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

    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .card-header {
        background: #fff;
        border-bottom: 2px solid #f0f0f0;
        padding: 25px 30px;
    }

    .card-body {
        padding: 0;
    }

    .table-responsive {
        border-radius: 0 0 20px 20px;
        overflow: hidden;
    }

    .data-table {
        margin-bottom: 0;
    }

    .data-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .data-table thead th {
        color: #fff;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 18px 15px;
        border: none;
        white-space: nowrap;
    }

    .data-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .data-table tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }

    .data-table tbody td {
        padding: 18px 15px;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #495057;
    }

    .product-img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .product-name {
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 4px;
    }

    .product-desc {
        font-size: 0.8rem;
        color: #6c757d;
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .badge-features {
        display: inline-block;
        background: #e8ecff;
        color: #667eea;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin: 2px;
    }

    .btn-action {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s ease;
        margin: 0 3px;
        font-size: 0.9rem;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: #fff;
    }

    .btn-edit:hover {
        transform: translateY(-3px) rotate(5deg);
        box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
        color: #fff;
    }

    .btn-delete {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: #fff;
    }

    .btn-delete:hover {
        transform: translateY(-3px) rotate(-5deg);
        box-shadow: 0 4px 12px rgba(250, 112, 154, 0.4);
        color: #fff;
    }

    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        text-decoration: none;
        display: inline-block;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    .btn-add i {
        margin-right: 8px;
    }

    .search-box {
        position: relative;
        max-width: 400px;
    }

    .search-box input {
        padding: 12px 45px 12px 20px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        width: 100%;
    }

    .search-box input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .search-box i {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 1rem;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state i {
        font-size: 5rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state h4 {
        color: #6c757d;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #adb5bd;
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

        .card-header {
            padding: 20px;
        }

        .search-box {
            max-width: 100%;
            margin-bottom: 15px;
        }

        .data-table {
            font-size: 0.85rem;
        }

        .data-table thead th,
        .data-table tbody td {
            padding: 12px 8px;
        }

        .product-img {
            width: 60px;
            height: 45px;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="page-header">
    <div class="container">
        <h2><i class="fas fa-box-open me-2"></i>Manajemen Produk</h2>
        <p>Kelola semua produk dan layanan GenZys</p>
    </div>
</div>

<div class="container pb-5">
    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Error!</strong> Ada masalah dengan input Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="search-box">
                        <input type="text"
                               id="searchInput"
                               class="form-control"
                               placeholder="Cari produk...">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-add">
                        <i class="fas fa-plus-circle"></i>Tambah Produk
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table" id="productTable">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 10%;">Gambar</th>
                            <th style="width: 20%;">Nama Produk</th>
                            <th style="width: 30%;">Deskripsi</th>
                            <th style="width: 20%;">Fitur Unggulan</th>
                            <th style="width: 15%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="product-img">
                                    @else
                                        <img src="{{ asset('assets/img/default-product.png') }}"
                                             alt="Default"
                                             class="product-img">
                                    @endif
                                </td>
                                <td>
                                    <div class="product-name">{{ $product->name }}</div>
                                </td>
                                <td>
                                    <div class="product-desc" title="{{ strip_tags($product->description) }}">
                                        {!! Str::limit(strip_tags($product->description), 100) !!}
                                    </div>
                                </td>
                                <td>
                                    @if(!empty($product->features) && is_array($product->features))
                                        @foreach(array_slice($product->features, 0, 2) as $feature)
                                            <span class="badge-features">{{ $feature }}</span>
                                        @endforeach
                                        @if(count($product->features) > 2)
                                            <span class="badge-features">+{{ count($product->features) - 2 }} lainnya</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-action btn-edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-action btn-delete"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open"></i>
                                        <h4>Belum Ada Produk</h4>
                                        <p>Klik tombol "Tambah Produk" untuk menambahkan produk baru</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#productTable tbody tr');

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });
</script>

<!-- Font Awesome -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection