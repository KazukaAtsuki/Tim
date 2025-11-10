@extends('layout.app')

@section('content')
<style>
    body {
        background: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section */
    .product-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 80px 0 100px;
        position: relative;
        overflow: hidden;
    }

    .product-hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -100px;
        right: -100px;
    }

    .product-hero::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        bottom: -80px;
        left: -80px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: #fff;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 8px 24px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero-title span {
        background: linear-gradient(to right, #fff, #e0e7ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-description {
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto;
        opacity: 0.95;
        line-height: 1.8;
    }

    /* Products Section */
    .products-section {
        padding: 60px 0 80px;
        margin-top: -50px;
        position: relative;
        z-index: 3;
    }

    .product-category-card {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        margin-bottom: 40px;
        height: 100%;
    }

    .product-category-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
    }

    .product-card-inner {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .product-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #fff;
        flex-shrink: 0;
    }

    .product-card-title {
        color: #fff;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        line-height: 1.3;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #fff;
        margin-top: 8px;
    }

    .product-card-body {
        padding: 30px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-description {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .product-image-container {
        width: 100%;
        height: 220px;
        background: #f8f9fa;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-category-card:hover .product-image-container img {
        transform: scale(1.08);
    }

    .product-features {
        margin-bottom: 25px;
        flex: 1;
    }

    .product-features-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a1a1a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-features-title i {
        color: #667eea;
    }

    .product-features-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .product-features-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 0.9rem;
        color: #495057;
        line-height: 1.6;
    }

    .product-features-list li:last-child {
        margin-bottom: 0;
    }

    .feature-icon {
        width: 24px;
        height: 24px;
        background: #e8ecff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .feature-icon i {
        color: #667eea;
        font-size: 0.65rem;
    }

    .features-more {
        color: #667eea;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 10px;
        display: inline-block;
    }

    .product-card-footer {
        padding: 0 30px 30px;
        display: flex;
        gap: 12px;
    }

    .btn-view-product {
        flex: 1;
        padding: 14px 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-view-product:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        color: #fff;
        transform: translateX(5px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-view-product i {
        transition: transform 0.3s ease;
    }

    .btn-view-product:hover i {
        transform: translateX(4px);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #f0f4ff 0%, #e8ecff 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
    }

    .empty-state-icon i {
        font-size: 3.5rem;
        color: #667eea;
    }

    .empty-state-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .empty-state-text {
        font-size: 1rem;
        color: #6c757d;
        max-width: 500px;
        margin: 0 auto 30px;
        line-height: 1.6;
    }

    .btn-back-home {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back-home:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .product-card-header {
            padding: 25px;
        }

        .product-card-body {
            padding: 25px;
        }
    }

    @media (max-width: 768px) {
        .product-hero {
            padding: 60px 0 80px;
        }

        .hero-title {
            font-size: 1.8rem;
        }

        .hero-description {
            font-size: 1rem;
        }

        .product-card-header {
            flex-direction: column;
            text-align: center;
            padding: 25px 20px;
        }

        .product-icon {
            width: 60px;
            height: 60px;
            font-size: 1.6rem;
        }

        .product-card-title {
            font-size: 1.3rem;
        }

        .product-card-body {
            padding: 20px;
        }

        .product-card-footer {
            padding: 0 20px 20px;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-category-card {
        animation: fadeInUp 0.6s ease-out backwards;
    }

    .product-category-card:nth-child(1) { animation-delay: 0.1s; }
    .product-category-card:nth-child(2) { animation-delay: 0.2s; }
    .product-category-card:nth-child(3) { animation-delay: 0.3s; }
    .product-category-card:nth-child(4) { animation-delay: 0.4s; }
    .product-category-card:nth-child(5) { animation-delay: 0.5s; }
    .product-category-card:nth-child(6) { animation-delay: 0.6s; }
</style>

<!-- Hero Section -->
<section class="product-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-box-open me-2"></i> Our Products
            </div>
            <h1 class="hero-title">
                Jelajahi <span>Kategori Produk</span> Kami
            </h1>
            <p class="hero-description">
                Temukan beragam solusi inovatif yang kami tawarkan, dikelompokkan untuk memenuhi kebutuhan spesifik bisnis Anda.
            </p>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                    <div class="col-lg-6 col-xl-6">
                        <div class="product-category-card">
                            <div class="product-card-inner">
                                <!-- Card Header -->
                                <div class="product-card-header">
                                    <div class="product-icon">
                                        <i class="fas fa-cube"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="product-card-title">{{ $product->name }}</h3>
                                        @if($product->category)
                                            <div class="category-badge">
                                                <i class="fas fa-tag"></i>
                                                {{ $product->category }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="product-card-body">
                                    @if($product->image)
                                        <div class="product-image-container">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                        </div>
                                    @endif

                                    @if($product->description)
                                        <p class="product-description">
                                            {{ $product->short_description }}
                                        </p>
                                    @endif

                                    @if($product->hasFeatures())
                                        <div class="product-features">
                                            <div class="product-features-title">
                                                <i class="fas fa-check-circle"></i>
                                                Fitur Unggulan
                                            </div>
                                            <ul class="product-features-list">
                                                @foreach($product->getFeaturedFeatures(3) as $feature)
                                                    <li>
                                                        <div class="feature-icon">
                                                            <i class="fas fa-check"></i>
                                                        </div>
                                                        <span>{{ $feature }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                            @if($product->getRemainingFeaturesCount(3) > 0)
                                                <span class="features-more">
                                                    +{{ $product->getRemainingFeaturesCount(3) }} fitur lainnya
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Footer -->
                                <div class="product-card-footer">
                                    <a href="{{ route('client.product.show', $product->slug) }}" class="btn-view-product">
                                        <span>Lihat Detail Produk</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h2 class="empty-state-title">Belum Ada Produk</h2>
                <p class="empty-state-text">
                    Saat ini belum ada kategori produk yang tersedia. Silakan kembali lagi nanti atau hubungi kami untuk informasi lebih lanjut.
                </p>
                <a href="{{ route('client.home') }}" class="btn-back-home">
                    <i class="fas fa-home"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Font Awesome -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection