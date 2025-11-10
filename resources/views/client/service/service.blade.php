@extends('layout.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Service Hero Section -->
  <div class="row align-items-center mb-5">
    <div class="col-lg-6 mb-4 mb-lg-0">
      <div class="pe-lg-4">
        <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold mb-3 px-3 py-2" style="font-size: 0.9rem;">
          Layanan Kami
        </span>
        <h1 class="fw-bold mb-4" style="font-size: 3rem; line-height: 1.2; color: #1a1a1a;">
          Solusi Digital untuk Mendorong Pertumbuhan Bisnis Anda
        </h1>
        <p class="text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8;">
          Mulai dari aplikasi enterprise yang kompleks hingga solusi mobile yang lincah, kami merancang teknologi inovatif yang terintegrasi untuk menjawab tantangan unik industri Anda.
        </p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="#services-list" class="btn btn-primary btn-lg px-4 py-3 fw-semibold shadow-sm">
            Lihat Semua Layanan
          </a>
          <a href="{{ route('admin.getstarted') }}" class="btn btn-light btn-lg fw-semibold px-4 py-3 shadow-sm" style="border-radius: 8px;">
            Hubungi Kami
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="position-relative">
        <!-- Image Collage -->
        <div class="row g-3">
          <div class="col-6">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px; transform: rotate(-2deg);">
              <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=500" alt="Team Meeting" class="img-fluid" style="height: 300px; object-fit: cover;">
            </div>
          </div>
          <div class="col-6 mt-5">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px; transform: rotate(2deg);">
              <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?w=500" alt="Design Work" class="img-fluid" style="height: 300px; object-fit: cover;">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Services List Section -->
  <div class="row mb-5" id="services-list">
    <div class="col-12 text-center mb-5">
      <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">Layanan Unggulan Kami</h2>
      <p class="text-muted" style="font-size: 1.1rem; max-width: 700px; margin: 0 auto;">
        Solusi komprehensif untuk transformasi digital bisnis Anda
      </p>
    </div>
  </div>

  <!-- Service Cards -->
  <div class="row g-4 mb-5">
    <!-- Web Development -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-code-alt" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">Web Development</h4>
              <span class="badge bg-success bg-opacity-10 text-success">Popular</span>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Membangun website modern, responsif, dan SEO-friendly dengan teknologi terkini seperti Laravel, React, dan Vue.js untuk menghadirkan pengalaman pengguna yang optimal.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Custom Web Application</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>E-Commerce Solution</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>CMS Development</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Progressive Web Apps</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>

    <!-- Mobile App Development -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-mobile" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">Mobile App Development</h4>
              <span class="badge bg-info bg-opacity-10 text-info">Trending</span>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Mengembangkan aplikasi mobile native dan cross-platform untuk iOS dan Android dengan performa tinggi dan user experience yang memukau.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>iOS & Android Apps</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Flutter Development</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>React Native Apps</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>App Maintenance</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>

    <!-- UI/UX Design -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-palette" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">UI/UX Design</h4>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Menciptakan desain interface yang intuitif dan engaging dengan pendekatan user-centered design untuk meningkatkan kepuasan pengguna.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>User Research & Testing</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Wireframing & Prototyping</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Visual Design</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Design System</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>

    <!-- Cloud Solutions -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-cloud" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">Cloud Solutions</h4>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Implementasi infrastruktur cloud yang scalable dan secure untuk mendukung pertumbuhan bisnis dengan biaya yang efisien.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>AWS & Azure Services</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Cloud Migration</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>DevOps Implementation</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Cloud Security</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>

    <!-- Digital Marketing -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-trending-up" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">Digital Marketing</h4>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Strategi pemasaran digital yang komprehensif untuk meningkatkan brand awareness dan konversi melalui berbagai channel online.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>SEO & SEM</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Social Media Marketing</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Content Marketing</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Email Campaigns</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>

    <!-- IT Consulting -->
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 service-card">
        <div class="card-body p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
              <i class="bx bx-briefcase" style="font-size: 2rem; color: #2b2e83;"></i>
            </div>
            <div class="flex-grow-1">
              <h4 class="fw-bold mb-2">IT Consulting</h4>
            </div>
          </div>
          <p class="text-muted mb-4" style="line-height: 1.7;">
            Konsultasi teknologi informasi untuk membantu bisnis mengoptimalkan infrastruktur IT dan mencapai tujuan transformasi digital.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Digital Strategy</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Technology Assessment</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>System Integration</li>
            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Process Optimization</li>
          </ul>
          <a href="#" class="btn btn-outline-primary w-100 fw-semibold">Pelajari Lebih Lanjut →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- CTA Section -->
  <div class="row mb-5" id="contact">
    <div class="col-12">
      <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #2b2e83, #6a4eff);">
        <div class="card-body text-center py-5 px-4">
          <h2 class="fw-bold text-white mb-3">Siap Memulai Proyek Anda?</h2>
          <p class="text-white mb-4 opacity-90" style="max-width: 600px; margin: 0 auto;">
            Hubungi kami sekarang dan diskusikan bagaimana kami dapat membantu mewujudkan visi digital Anda
          </p>
          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="#" class="btn btn-light btn-lg px-4 py-3 fw-semibold shadow-sm">
              <i class="bx bx-phone me-2"></i> Konsultasi Gratis
            </a>
            <a href="#" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
              <i class="bx bx-envelope me-2"></i> Email Kami
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
.service-card {
  transition: all 0.3s ease;
  border-radius: 15px;
}

.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15) !important;
}

.service-card .btn {
  transition: all 0.3s ease;
}

.service-card:hover .btn {
  background-color: #2b2e83;
  color: white;
  border-color: #2b2e83;
}

@media (max-width: 991px) {
  h1 {
    font-size: 2.2rem !important;
  }

  .service-card {
    margin-bottom: 1.5rem;
  }
}

/* Smooth scroll */
html {
  scroll-behavior: smooth;
}
</style>

@endsection