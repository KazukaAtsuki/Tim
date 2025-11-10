@extends('layout.app')

@section('content')
<style>
    body {
        background: #ffffff;
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section - Modern Wave Design */
    .hero-about {
        background: linear-gradient(165deg, #1a5490 0%, #2b6cb0 50%, #3b82f6 100%);
        padding: 120px 0 180px;
        position: relative;
        overflow: hidden;
    }

    .hero-about::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;
        background-size: cover;
    }

    .hero-about::after {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.3) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-30px); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 25px;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .hero-content h1 span {
        background: linear-gradient(90deg, #60a5fa 0%, #93c5fd 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-content p {
        font-size: 1.15rem;
        color: #dbeafe;
        line-height: 1.8;
        margin-bottom: 0;
        max-width: 550px;
    }

    /* Hero Images - Unique Layout */
    .hero-images-wrapper {
        position: relative;
        z-index: 2;
    }

    .hero-main-image {
        position: relative;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        transform: perspective(1000px) rotateY(-8deg);
        transition: transform 0.4s ease;
    }

    .hero-main-image:hover {
        transform: perspective(1000px) rotateY(0deg);
    }

    .hero-main-image img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
    }

    .hero-floating-card {
        position: absolute;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 20px 25px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        z-index: 3;
    }

    .hero-floating-card-1 {
        top: 30px;
        left: -30px;
        width: 180px;
    }

    .hero-floating-card-2 {
        bottom: 30px;
        right: -30px;
        width: 200px;
    }

    .floating-card-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .floating-card-icon i {
        color: white;
        font-size: 1.2rem;
    }

    .floating-card-text {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e40af;
        margin: 0;
    }

    .floating-card-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e3a8a;
        margin: 0;
    }

    /* About Section - Card Style */
    .about-section {
        padding: 100px 0;
        background: #ffffff;
    }

    .about-label {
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
        margin-bottom: 25px;
    }

    .about-label i {
        font-size: 1rem;
    }

    .about-heading {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 25px;
        line-height: 1.3;
    }

    .about-heading .highlight {
        position: relative;
        color: #2563eb;
    }

    .about-heading .highlight::after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 0;
        right: 0;
        height: 12px;
        background: linear-gradient(90deg, #93c5fd 0%, transparent 100%);
        z-index: -1;
        border-radius: 5px;
    }

    .about-text {
        font-size: 1.05rem;
        color: #475569;
        line-height: 1.9;
        margin-bottom: 20px;
    }

    .about-image-box {
        position: relative;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(37, 99, 235, 0.15);
    }

    .about-image-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, transparent 100%);
        z-index: 1;
    }

    .about-image-box img {
        width: 100%;
        height: auto;
        display: block;
    }

    .about-badge-overlay {
        position: absolute;
        bottom: 25px;
        left: 25px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 15px 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        z-index: 2;
    }

    .about-badge-overlay i {
        color: #2563eb;
        font-size: 1.5rem;
    }

    /* Vision Mission - Modern Cards */
    .vm-section {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        padding: 100px 0;
    }

    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-subtitle {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: block;
    }

    .section-main-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
    }

    .section-desc {
        color: #64748b;
        font-size: 1.05rem;
        max-width: 700px;
        margin: 0 auto;
    }

    .vm-box {
        background: white;
        border-radius: 25px;
        padding: 45px;
        box-shadow: 0 10px 40px rgba(37, 99, 235, 0.08);
        border: 2px solid #e0e7ff;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .vm-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .vm-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(37, 99, 235, 0.15);
        border-color: #3b82f6;
    }

    .vm-box:hover::before {
        transform: scaleX(1);
    }

    .vm-icon-wrapper {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }

    .vm-icon-wrapper i {
        color: white;
        font-size: 2rem;
    }

    .vm-box h3 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .vm-box p {
        font-size: 1rem;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .vm-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .vm-list li {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 18px;
        font-size: 0.95rem;
        color: #334155;
        line-height: 1.6;
    }

    .vm-list-icon {
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .vm-list-icon i {
        color: #2563eb;
        font-size: 0.75rem;
    }

    /* Branding Section - Diagonal Layout */
    .branding-section {
        padding: 100px 0;
        background: white;
        position: relative;
        overflow: hidden;
    }

    .branding-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -200px;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(191, 219, 254, 0.3) 0%, transparent 70%);
        border-radius: 50%;
    }

    .branding-image-container {
        position: relative;
    }

    .branding-main-img {
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(37, 99, 235, 0.2);
        transform: rotate(-3deg);
        transition: transform 0.4s ease;
    }

    .branding-main-img:hover {
        transform: rotate(0deg);
    }

    .branding-main-img img {
        width: 100%;
        height: auto;
        display: block;
    }

    .branding-item {
        background: white;
        padding: 25px;
        border-radius: 18px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(37, 99, 235, 0.08);
        border: 1px solid #e0e7ff;
        transition: all 0.3s ease;
    }

    .branding-item:hover {
        transform: translateX(10px);
        box-shadow: 0 10px 35px rgba(37, 99, 235, 0.15);
        border-color: #3b82f6;
    }

    .branding-item-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.3rem;
    }

    .icon-blue { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #2563eb; }
    .icon-orange { background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%); color: #ea580c; }
    .icon-purple { background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%); color: #9333ea; }
    .icon-green { background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%); color: #16a34a; }

    .branding-item-content h5 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .branding-item-content p {
        font-size: 0.95rem;
        color: #475569;
        margin: 0;
        line-height: 1.6;
    }

    /* Values Section - Grid Cards */
    .values-section {
        padding: 100px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }

    .value-box {
        background: white;
        border-radius: 22px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(37, 99, 235, 0.06);
        border: 1px solid #e0e7ff;
        transition: all 0.4s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .value-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .value-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 45px rgba(37, 99, 235, 0.15);
        border-color: #93c5fd;
    }

    .value-box:hover::before {
        opacity: 1;
    }

    .value-icon-box {
        width: 65px;
        height: 65px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        font-size: 1.6rem;
        position: relative;
        z-index: 1;
    }

    .value-box h5 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 15px;
        position: relative;
        z-index: 1;
    }

    .value-box p {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.7;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    /* Team Section - Profile Cards */
    .team-section {
        padding: 100px 0;
        background: white;
    }

    .team-member-card {
        background: white;
        border-radius: 25px;
        padding: 40px 30px;
        box-shadow: 0 10px 40px rgba(37, 99, 235, 0.08);
        border: 2px solid #e0e7ff;
        transition: all 0.4s ease;
        height: 100%;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .team-member-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .team-member-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(37, 99, 235, 0.15);
        border-color: #3b82f6;
    }

    .team-member-card:hover::before {
        transform: scaleX(1);
    }

    .team-photo {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 22px;
        border: 4px solid #dbeafe;
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.15);
        position: relative;
    }

    .team-photo::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, transparent 100%);
    }

    .team-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .team-member-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .team-member-position {
        font-size: 0.88rem;
        color: #2563eb;
        font-weight: 600;
        margin-bottom: 18px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .team-member-bio {
        font-size: 0.9rem;
        color: #475569;
        line-height: 1.7;
    }

    /* Admin Edit Button */
    .admin-edit-btn {
        position: fixed;
        bottom: 35px;
        right: 35px;
        z-index: 1000;
    }

    .btn-edit-floating {
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 1.4rem;
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        transition: all 0.3s ease;
    }

    .btn-edit-floating:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        transform: translateY(-5px) rotate(90deg);
        box-shadow: 0 12px 35px rgba(37, 99, 235, 0.5);
    }

    @media (max-width: 768px) {
        .hero-content h1 { font-size: 2.2rem; }
        .section-main-title { font-size: 2rem; }
        .about-heading { font-size: 2rem; }
        .hero-floating-card-1,
        .hero-floating-card-2 { display: none; }
        .branding-main-img { transform: rotate(0deg); }
    }
</style>

<!-- Hero Section (Dynamic) -->
<section class="hero-about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="hero-content">
                    <h1>{!! nl2br(e($about->hero_title)) !!}</h1>
                    <p>{{ $about->hero_description }}</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-images-wrapper">
                    <div class="hero-main-image">
                        @if($about->hero_image_main)
                            <img src="{{ asset('storage/' . $about->hero_image_main) }}" alt="GenZys Team">
                        @else
                            <img src="{{ asset('assets/img/team-work.jpg') }}" alt="GenZys Team">
                        @endif
                    </div>
                    <div class="hero-floating-card hero-floating-card-1">
                        <div class="floating-card-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <p class="floating-card-text">Projects</p>
                        <p class="floating-card-number">150+</p>
                    </div>
                    <div class="hero-floating-card hero-floating-card-2">
                        <div class="floating-card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <p class="floating-card-text">Happy Clients</p>
                        <p class="floating-card-number">80+</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section (Dynamic) -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2">
                <div class="about-image-box">
                    @if($about->about_image)
                        <img src="{{ asset('storage/' . $about->about_image) }}" alt="About GenZys">
                    @else
                        <img src="{{ asset('assets/img/about-team.jpg') }}" alt="About GenZys">
                    @endif
                    <div class="about-badge-overlay">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="about-label">
                    <i class="fas fa-lightbulb"></i>
                    {{ $about->about_badge }}
                </span>
                <h2 class="about-heading">{!! nl2br(e($about->about_title)) !!}</h2>
                <p class="about-text">{{ $about->about_description_1 }}</p>
                <p class="about-text">{{ $about->about_description_2 }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission Section (Dynamic) -->
<section class="vm-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">VISI & MISI</span>
            <h2 class="section-main-title">Visi & Misi Kami</h2>
            <p class="section-desc">Landasan utama komitmen kami untuk memberikan keunggulan dan inovasi berkelanjutan</p>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="vm-box">
                    <div class="vm-icon-wrapper">
                        <i class="fas fa-telescope"></i>
                    </div>
                    <h3>Visi Kami</h3>
                    <p>{{ $about->vision }}</p>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="vm-box">
                    <div class="vm-icon-wrapper">
                        <i class="fas fa-target"></i>
                    </div>
                    <h3>Misi Kami</h3>
                    <ul class="vm-list">
                        @if(is_array($about->mission) && count($about->mission) > 0)
                            @foreach($about->mission as $missionItem)
                                <li>
                                    <div class="vm-list-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span>{{ $missionItem }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Branding Image Section (Static) -->
<section class="branding-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">IDENTITAS KAMI</span>
            <h2 class="section-main-title">Branding Image</h2>
            <p class="section-desc">Empat pilar utama yang menjadi fondasi dan mendefinisikan karakter GenZys dalam setiap karya</p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="branding-image-container">
                    <div class="branding-main-img">
                        <img src="{{ asset('assets/img/backgroundhome.png') }}" alt="Branding GenZys" class="img-fluid">
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="branding-item d-flex gap-3">
                    <div class="branding-item-icon icon-blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="branding-item-content">
                        <h5>Society</h5>
                        <p><strong>"Spirit of Young Creation"</strong> — Semangat muda menjadi kekuatan lahirnya karya yang penuh imajinasi, berani, dan berbeda.</p>
                    </div>
                </div>

                <div class="branding-item d-flex gap-3">
                    <div class="branding-item-icon icon-orange">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="branding-item-content">
                        <h5>Climate</h5>
                        <p><strong>Kreativitas & Inovasi</strong> — Selalu melahirkan karya baru yang relevan dengan perkembangan zaman.</p>
                    </div>
                </div>

                <div class="branding-item d-flex gap-3">
                    <div class="branding-item-icon icon-purple">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="branding-item-content">
                        <h5>Lifestyle</h5>
                        <p><strong>Energi Generasi Muda</strong> — Lincah, beradaptasi, dan berani mengambil setiap tantangan.</p>
                    </div>
                </div>

                <div class="branding-item d-flex gap-3">
                    <div class="branding-item-icon icon-green">
                        <i class="fas fa-city"></i>
                    </div>
                    <div class="branding-item-content">
                        <h5>Infrastructure</h5>
                        <p><strong>Kesan Modern & Visioner</strong> — Mengajak klien untuk ikut bergerak maju bersama kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Values Section (Static) -->
<section class="values-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">NILAI-NILAI KAMI</span>
            <h2 class="section-main-title">Nilai-Nilai Perusahaan</h2>
            <p class="section-desc">Fondasi yang membentuk budaya, karakter, dan kepribadian kami dalam setiap aspek pekerjaan dan pelayanan</p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-blue">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h5>Innovation</h5>
                    <p>Kami selalu berinovasi dan menghasilkan ide-ide kreatif dan teknologi terbaru untuk memberikan solusi terbaik.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-purple">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h5>Creativity</h5>
                    <p>Kami percaya bahwa kreativitas adalah kunci untuk menciptakan solusi yang unik dan menarik bagi klien kami.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-green">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Integrity</h5>
                    <p>Kami menjunjung tinggi kejujuran, transparansi, dan profesionalisme dalam setiap keputusan dan tindakan kami.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-orange">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h5>Collaboration</h5>
                    <p>Bekerja sama adalah kunci kesuksesan kami, mitra, dan tim internal untuk mencapai hasil terbaik.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-blue">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5>Agility</h5>
                    <p>Cepat beradaptasi dengan perubahan teknologi dan kebutuhan klien untuk selalu relevan dan responsif.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="value-box">
                    <div class="value-icon-box icon-green">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h5>Sustainability</h5>
                    <p>Membangun solusi yang mendukung pertumbuhan berkelanjutan dan ramah lingkungan untuk masa depan yang lebih baik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section (Static) -->
<section class="team-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">KENALI KAMI</span>
            <h2 class="section-main-title">Tim Kami</h2>
            <p class="section-desc">Tim kami terdiri dari individu dengan berbagai latar belakang yang saling melengkapi. Bersama-sama, kami menghadirkan dampak positif di dunia digital</p>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-photo">
                        <img src="{{ asset('assets/img/farhan.png') }}" alt="Farhan Aditya">
                    </div>
                    <h5 class="team-member-name">Farhan Aditya</h5>
                    <span class="team-member-position">Chief Executive Officer</span>
                    <p class="team-member-bio">
                        Farhan adalah visioner yang memimpin GenZys dengan passion untuk inovasi dan pengalaman lebih dari 10 tahun di industri teknologi.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-photo">
                        <img src="{{ asset('assets/img/ahmad.png') }}" alt="Ahmad Refi">
                    </div>
                    <h5 class="team-member-name">Ahmad Refi</h5>
                    <span class="team-member-position">Chief Operating Officer</span>
                    <p class="team-member-bio">
                        Mengawasi seluruh operasi perusahaan dan memastikan setiap proyek berjalan lancar dengan efisiensi maksimal dan kualitas terjaga.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-photo">
                        <img src="{{ asset('assets/img/kemas.png') }}" alt="Kemal Rafli">
                    </div>
                    <h5 class="team-member-name">Kemas Rafli</h5>
                    <span class="team-member-position">Chief Technology Officer</span>
                    <p class="team-member-bio">
                        Ahli teknologi yang bertanggung jawab atas pengembangan produk dan inovasi teknologi untuk menghadirkan solusi terdepan.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="team-member-card">
                    <div class="team-photo">
                        <img src="{{ asset('assets/img/samuel.png') }}" alt="Samuel Bernard">
                    </div>
                    <h5 class="team-member-name">Samuel Bernard</h5>
                    <span class="team-member-position">Chief R&D Officer</span>
                    <p class="team-member-bio">
                        Memimpin riset dan pengembangan produk baru dengan fokus pada inovasi berkelanjutan dan teknologi masa depan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admin Edit Button -->
@auth
<div class="admin-edit-btn">
    <a href="{{ route('admin.about.edit') }}" class="btn-edit-floating" title="Edit About Page">
        <i class="fas fa-pen"></i>
    </a>
</div>
@endauth

<!-- Font Awesome -->
@if(!isset($fontAwesomeLoaded))
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endif

@endsection