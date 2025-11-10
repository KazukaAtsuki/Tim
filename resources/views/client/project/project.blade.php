@extends('layout.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section */
    .hero-project {
        padding: 80px 0 60px;
        background: linear-gradient(135deg, #1a5490 0%, #2b6cb0 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-project::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.3) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-content h1 {
        font-size: 2.8rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.3;
        margin-bottom: 20px;
    }

    .hero-content h1 span {
        color: #93c5fd;
    }

    .hero-content p {
        font-size: 1.05rem;
        color: #dbeafe;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .btn-hero {
        background: white;
        color: #1e40af;
        font-weight: 600;
        padding: 14px 35px;
        border-radius: 12px;
        border: none;
        box-shadow: 0 8px 20px rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        font-size: 1rem;
        text-decoration: none;
        display: inline-block;
    }

    .btn-hero:hover {
        background: #f0f9ff;
        color: #1e3a8a;
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(255, 255, 255, 0.3);
    }

    .hero-image-box {
        position: relative;
        z-index: 2;
    }

    .hero-image-card {
        background: white;
        border-radius: 20px;
        padding: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .hero-image-card img {
        border-radius: 15px;
        width: 100%;
        height: auto;
    }

    /* Projects Section */
    .projects-section {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        padding: 10px 24px;
        border-radius: 50px;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
    }

    .section-description {
        font-size: 1.05rem;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Project Card */
    .project-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(37, 99, 235, 0.08);
        border: 2px solid #e0e7ff;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .project-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(37, 99, 235, 0.15);
        border-color: #3b82f6;
    }

    .project-image {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .project-card:hover .project-image img {
        transform: scale(1.08);
    }

    .project-category {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        color: #2563eb;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 6px 14px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .project-content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .project-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .project-description {
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 20px;
        flex: 1;
    }

    .project-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 15px;
        border-top: 1px solid #e0e7ff;
    }

    .btn-view-detail {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2563eb;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-view-detail:hover {
        color: #1d4ed8;
        gap: 12px;
    }

    .btn-view-detail i {
        font-size: 0.85rem;
        transition: transform 0.3s ease;
    }

    .btn-view-detail:hover i {
        transform: translateX(4px);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
    }

    .empty-state-icon i {
        font-size: 3rem;
        color: #3b82f6;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 15px;
    }

    .empty-state p {
        font-size: 1rem;
        color: #64748b;
        margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2rem;
        }
        .section-title {
            font-size: 2rem;
        }
        .hero-project {
            padding: 60px 0 40px;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-project">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Text -->
            <div class="col-lg-6 col-md-12 mb-5 mb-lg-0">
                <div class="hero-content">
                    <h1>
                        Proyek inovatif dan berskala global<br>
                        untuk <span>mewujudkan visi Anda</span>
                    </h1>
                    <p>
                        Temukan beragam proyek bernilai tinggi — dikembangkan dengan kreativitas, teknologi,
                        dan strategi tepat guna untuk mendorong pertumbuhan serta kesuksesan bisnis Anda
                        di kancah global.
                    </p>
                    <a href="#projects" class="btn btn-hero">
                        Lihat Proyek
                    </a>
                </div>
            </div>

            <!-- Right Image -->
            <div class="col-lg-6 col-md-12">
                <div class="hero-image-box">
                    <div class="hero-image-card">
                        <img src="{{ asset('assets/img/backgroundhome.png') }}" alt="Project Preview">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="projects-section" id="projects">
    <div class="container">
        <div class="section-header">
            <span class="section-label">
                <i class="fas fa-briefcase"></i>
                PORTOFOLIO KAMI
            </span>
            <h2 class="section-title">Kategori Produk Kami</h2>
            <p class="section-description">
                Temukan beragam solusi inovatif yang kami tawarkan untuk memenuhi kebutuhan spesifik bisnis Anda
            </p>
        </div>

        @if(isset($products) && $products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="project-card">
                            <div class="project-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ asset('assets/img/default-project.jpg') }}" alt="{{ $product->name }}">
                                @endif
                                @if($product->category)
                                    <div class="project-category">{{ $product->category }}</div>
                                @endif
                            </div>
                            <div class="project-content">
                                <h3 class="project-title">{{ $product->name }}</h3>
                                <p class="project-description">
                                    {{ Str::limit($product->description, 120) }}
                                </p>
                                <div class="project-footer">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn-view-detail">
                                        View Details
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3>Belum Ada Produk</h3>
                <p>Produk yang telah dibuat akan ditampilkan di sini</p>
            </div>
        @endif
    </div>
</section>

<!-- Font Awesome (if not already loaded) -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection