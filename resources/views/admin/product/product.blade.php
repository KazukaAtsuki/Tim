@extends('layout.appadmin')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        color: #1a1a1a;
        font-family: 'Poppins', sans-serif;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title h2 {
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 15px;
    }

    .section-title span {
        color: #0056d2;
    }

    .section-title p {
        color: #6c757d;
        font-size: 1rem;
        max-width: 700px;
        margin: 0 auto;
    }

    .product-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.4s ease;
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        padding: 40px;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 86, 210, 0.15);
    }

    .product-card:hover .admin-actions {
        opacity: 1;
    }

    .product-card.reverse {
        flex-direction: row-reverse;
    }

    .product-image {
        flex: 0 0 45%;
        max-width: 45%;
        padding: 20px;
    }

    .product-image img {
        width: 100%;
        height: auto;
        border-radius: 16px;
        object-fit: cover;
    }

    .product-content {
        flex: 1;
        padding: 0 30px;
    }

    .product-content h3 {
        font-weight: 700;
        font-size: 1.8rem;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .product-content .description {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .featured-badge {
        display: inline-block;
        background: #f0f4ff;
        color: #0056d2;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 6px 14px;
        border-radius: 20px;
        margin-bottom: 20px;
    }

    .featured-products {
        margin-top: 20px;
    }

    .featured-products-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #0056d2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .featured-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .featured-item:last-child {
        border-bottom: none;
    }

    .featured-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .featured-icon i {
        color: #fff;
        font-size: 1.1rem;
    }

    .featured-name {
        font-size: 0.9rem;
        color: #333;
        font-weight: 500;
    }

    .btn-view-all {
        display: inline-block;
        background: #003d82;
        color: #fff;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 12px 28px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-top: 20px;
    }

    .btn-view-all:hover {
        background: #002a5c;
        color: #fff;
        transform: translateX(5px);
    }

    .btn-view-all i {
        margin-left: 8px;
        transition: margin-left 0.3s ease;
    }

    .btn-view-all:hover i {
        margin-left: 12px;
    }

    .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 14px 28px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        white-space: nowrap;
    }

    .btn-create:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-create i {
        font-size: 1.1rem;
    }

    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 50px;
        gap: 30px;
    }

    .header-section .section-title {
        margin-bottom: 0;
        text-align: left;
    }

    .header-section .section-title p {
        margin: 0;
    }

    /* Admin Actions - Floating Buttons */
    .admin-actions {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 10;
    }

    .btn-admin {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: #fff;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
        color: #fff;
        transform: translateY(-3px) rotate(15deg);
        box-shadow: 0 6px 16px rgba(245, 87, 108, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: #fff;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #fee140 0%, #fa709a 100%);
        color: #fff;
        transform: translateY(-3px) rotate(-15deg);
        box-shadow: 0 6px 16px rgba(250, 112, 154, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state p {
        color: #6c757d;
        font-size: 1.1rem;
    }

    @media (max-width: 992px) {
        .product-card,
        .product-card.reverse {
            flex-direction: column;
            padding: 30px;
        }

        .product-image {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 20px;
        }

        .product-content {
            padding: 0;
        }

        .header-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-section .section-title {
            text-align: center;
        }

        .btn-create {
            width: 100%;
            justify-content: center;
        }

        .admin-actions {
            opacity: 1;
        }
    }

    @media (max-width: 576px) {
        .section-title h2 {
            font-size: 1.8rem;
        }

        .product-content h3 {
            font-size: 1.4rem;
        }

        .btn-admin {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="section-title text-start mb-0" style="flex: 1;">
            <h2>Jelajahi <span>Kategori Produk</span> Kami</h2>
            <p class="mx-0">Temukan beragam solusi inovatif yang kami tawarkan untuk memenuhi kebutuhan spesifik bisnis Anda.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.createproduct') }}" class="btn-create">
                <i class="fas fa-plus-circle"></i> Tambah Produk
            </a>
        </div>
    </div>

    <div class="products-container">
        @forelse($products as $index => $product)
            <div class="product-card {{ $index % 2 != 0 ? 'reverse' : '' }}">
                <!-- Admin Actions (Edit & Delete) -->
                <div class="admin-actions">
                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="btn-admin btn-edit"
                       title="Edit Produk">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-admin btn-delete"
                                title="Hapus Produk">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>

                <div class="product-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="{{ asset('images/default-product.png') }}" alt="{{ $product->name }}">
                    @endif
                </div>

                <div class="product-content">
                    <h3>{{ $product->name }}</h3>
                    <p class="description">{{ $product->description }}</p>

                    @if(!empty($product->features) && is_array($product->features) && count($product->features) > 0)
                        <div class="featured-products">
                            <div class="featured-products-label">PRODUK UNGGULAN</div>
                            @foreach($product->features as $feature)
                                <div class="featured-item">
                                    <div class="featured-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="featured-name">{{ $feature }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <a href="#" class="btn-view-all">
                        Lihat Semua Produk <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>Belum ada produk yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Font Awesome (jika belum ada) -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection