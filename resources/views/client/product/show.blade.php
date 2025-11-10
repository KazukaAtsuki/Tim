@extends('layout.app')

@section('content')
<style>
    :root {
        --primary: #1a5490;
        --primary-dark: #003b8a;
        --text-muted: #6c757d;
    }

    /* Hero Section */
    .product-hero {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        padding: 80px 0 60px;
        margin-bottom: 60px;
    }

    .product-hero .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 20px;
    }

    .product-hero .breadcrumb-item {
        font-size: 0.9rem;
    }

    .product-hero .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .product-hero .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }

    .product-hero .breadcrumb-item.active {
        color: var(--text-muted);
    }

    .product-category {
        display: inline-block;
        background: linear-gradient(135deg, var(--primary) 0%, #2b6cb0 100%);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
    }

    .product-title {
        font-size: 3rem;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .product-subtitle {
        font-size: 1.2rem;
        color: var(--text-muted);
        line-height: 1.7;
        max-width: 800px;
    }

    /* Product Image Section */
    .product-image-section {
        margin-bottom: 60px;
    }

    .product-image-wrapper {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        transition: all 0.4s ease;
    }

    .product-image-wrapper:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.2);
    }

    .product-image-wrapper img {
        width: 100%;
        height: auto;
        display: block;
    }

    .image-badge {
        position: absolute;
        top: 24px;
        left: 24px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }

    /* Content Section */
    .product-content {
        background: #fff;
        border-radius: 24px;
        padding: 50px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title .icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary) 0%, #2b6cb0 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
    }

    .product-description {
        font-size: 1.05rem;
        color: #333;
        line-height: 1.8;
        margin-bottom: 40px;
    }

    .product-description p {
        margin-bottom: 16px;
    }

    .product-description ul,
    .product-description ol {
        margin-left: 20px;
        margin-bottom: 16px;
    }

    .product-description li {
        margin-bottom: 8px;
    }

    /* Features Grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .feature-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 2px solid #bae6fd;
        border-radius: 16px;
        padding: 24px;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(26, 84, 144, 0.15);
        border-color: var(--primary);
    }

    .feature-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, var(--primary) 0%, #2b6cb0 100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        box-shadow: 0 4px 15px rgba(26, 84, 144, 0.3);
    }

    .feature-icon i {
        color: white;
        font-size: 1.5rem;
    }

    .feature-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .feature-text {
        font-size: 0.95rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--primary) 0%, #2b6cb0 100%);
        border-radius: 24px;
        padding: 60px 40px;
        text-align: center;
        color: white;
        box-shadow: 0 20px 60px rgba(26, 84, 144, 0.3);
        margin-bottom: 60px;
    }

    .cta-section h3 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .cta-section p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 32px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-cta {
        background: white;
        color: var(--primary);
        padding: 16px 40px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .btn-cta:hover {
        background: #f8fafc;
        color: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        padding: 12px 24px;
        border: 2px solid var(--primary);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: var(--primary);
        color: white;
        transform: translateX(-5px);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .product-title {
            font-size: 2.2rem;
        }

        .product-content {
            padding: 30px;
        }

        .section-title {
            font-size: 1.6rem;
        }

        .cta-section {
            padding: 40px 24px;
        }

        .cta-section h3 {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 768px) {
        .product-hero {
            padding: 60px 0 40px;
        }

        .product-title {
            font-size: 1.8rem;
        }

        .product-subtitle {
            font-size: 1rem;
        }

        .product-content {
            padding: 24px;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }

        .cta-section h3 {
            font-size: 1.5rem;
        }

        .btn-cta {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<!-- Hero Section -->
<section class="product-hero">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <!-- Category Badge -->
        @if($product->category)
            <span class="product-category">
                <i class="fas fa-tag me-2"></i>{{ $product->category }}
            </span>
        @endif

        <!-- Product Title -->
        <h1 class="product-title">{{ $product->name }}</h1>

        <!-- Product Subtitle -->
        <p class="product-subtitle">
            {{ $product->getShortDescriptionAttribute() }}
        </p>
    </div>
</section>

<!-- Product Image Section -->
<section class="product-image-section">
    <div class="container">
        <div class="product-image-wrapper">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <img src="{{ asset('assets/img/default-product-large.png') }}" alt="{{ $product->name }}">
            @endif
            <div class="image-badge">
                <i class="fas fa-star me-2"></i>Produk Unggulan
            </div>
        </div>
    </div>
</section>

<!-- Product Description Section -->
<section class="container mb-5">
    <div class="product-content">
        <h2 class="section-title">
            <span class="icon"><i class="fas fa-info-circle"></i></span>
            Tentang Produk
        </h2>
        <div class="product-description">
            {!! $product->description !!}
        </div>
    </div>
</section>

<!-- Features Section -->
@if($product->hasFeatures())
<section class="container mb-5">
    <div class="product-content">
        <h2 class="section-title">
            <span class="icon"><i class="fas fa-star"></i></span>
            Fitur Unggulan
        </h2>
        <div class="features-grid">
            @foreach($product->features as $index => $feature)
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h4 class="feature-title">Fitur {{ $index + 1 }}</h4>
                    <p class="feature-text">{{ $feature }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="container mb-5">
    <div class="cta-section">
        <h3>Tertarik dengan Produk Ini?</h3>
        <p>Hubungi kami sekarang untuk konsultasi gratis dan dapatkan solusi terbaik untuk kebutuhan bisnis Anda</p>
        <a href="{{ route('contact') }}" class="btn-cta">
            <i class="fas fa-phone-alt"></i>
            Hubungi Kami Sekarang
        </a>
    </div>
</section>

<!-- Back Button -->
<section class="container mb-5">
    <a href="{{ route('products.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Daftar Produk
    </a>
</section>

<!-- Font Awesome -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection