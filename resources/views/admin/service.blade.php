@extends('layout.appadmin')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Poppins', sans-serif;
        color: #fff;
        min-height: 100vh;
    }

    .service-section {
        padding: 100px 0;
    }

    .service-card {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        padding: 30px;
        transition: all 0.3s ease;
        text-align: center;
    }

    .service-card:hover {
        transform: translateY(-8px);
        background: rgba(255, 255, 255, 0.2);
    }

    .service-icon {
        font-size: 45px;
        margin-bottom: 20px;
        color: #fff;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 50px;
        text-align: center;
        font-size: 2.5rem;
    }

    .navbar a {
        color: #fff !important;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
    <div class="container">
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        </div>
    </div>
</nav>

<section class="service-section">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card shadow-lg">
                    <div class="service-icon">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h4>Web Development</h4>
                    <p>Kami membuat website profesional dan responsif yang disesuaikan dengan kebutuhan bisnis Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card shadow-lg">
                    <div class="service-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h4>Mobile App</h4>
                    <p>Pengembangan aplikasi mobile modern untuk Android & iOS menggunakan Flutter & Laravel API.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card shadow-lg">
                    <div class="service-icon">
                        <i class="bi bi-cloud-upload"></i>
                    </div>
                    <h4>Cloud Integration</h4>
                    <p>Solusi integrasi cloud untuk memastikan data Anda aman, cepat diakses, dan mudah dikelola.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection