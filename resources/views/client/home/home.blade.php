@extends('layout.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Hero Section with Background Image -->
  <div class="row">
    <div class="col-12 mb-6">
      <div class="card border-0 shadow-lg overflow-hidden position-relative" style="min-height: 400px;">
        <!-- Background Image with Overlay -->
        <div class="position-absolute w-100 h-100" style="top: 0; left: 0; z-index: 0;">
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200"
               alt="Team Working"
               class="w-100 h-100"
               style="object-fit: cover; filter: brightness(0.4);">
        </div>

        <!-- Purple Overlay -->
        <div class="position-absolute w-100 h-100" style="top: 0; left: 0; background: linear-gradient(135deg, rgba(67, 97, 238, 0.8), rgba(114, 9, 183, 0.7)); z-index: 1;"></div>

        <!-- Content -->
        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center position-relative py-5 px-4" style="z-index: 2; min-height: 400px;">
          <h1 class="fw-bold mb-3 text-white" style="font-size: 2.8rem; letter-spacing: 0.5px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
            PT GenZys Digital Creativindo
          </h1>
          <p class="mb-4 text-white" style="max-width: 650px; font-size: 1.15rem; line-height: 1.7; opacity: 0.95; text-shadow: 0 1px 5px rgba(0,0,0,0.2);">
            Youthful enthusiasm is the power that gives birth to works that are full of imagination, bold and different.
          </p>
          <div class="d-flex gap-3 flex-wrap justify-content-center">
            <a href="{{ route('admin.getstarted') }}" class="btn btn-light btn-lg fw-semibold px-4 py-3 shadow-sm" style="border-radius: 8px;">
              Get Started →
            </a>
            <a href="{{ route('admin.project') }}" class="btn btn-outline-light btn-lg fw-semibold px-4 py-3" style="border-radius: 8px; border-width: 2px;">
              Project yang kami selesaikan
            </a>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Trusted By Section -->
<div class="row mb-5">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body py-5 px-4">
          <p class="text-center text-muted mb-4" style="font-style: italic; font-size: 0.95rem; font-weight: 500;">
            Our Completed Project & Trusted By
          </p>
          <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
            <!-- Logo dengan ukuran kecil, rapi, dan responsif -->
            <img src="https://genzys.tech/images/partner/dbs.png"
                 height="40"
                 class="img-fluid"
                 style="max-height: 40px; object-fit: contain; opacity: 0.8;"
                 alt="DBS">

            <img src="https://genzys.tech/images/partner/mandirisekuritas.png"
                 height="40"
                 class="img-fluid"
                 style="max-height: 40px; object-fit: contain; opacity: 0.8;"
                 alt="Mandiri Sekuritas">

            <img src="https://genzys.tech/images/partner/syscal.png"
                 height="40"
                 class="img-fluid"
                 style="max-height: 40px; object-fit: contain; opacity: 0.8;"
                 alt="Syscal">

            <img src="https://genzys.tech/images/partner/uob.png"
                 height="40"
                 class="img-fluid"
                 style="max-height: 40px; object-fit: contain; opacity: 0.8;"
                 alt="UOB">

            <img src="https://genzys.tech/images/partner/bankmuamalat.png"
                 height="40"
                 class="img-fluid"
                 style="max-height: 40px; object-fit: contain; opacity: 0.8;"
                 alt="Bank Muamalat">
          </div>

          <!-- Carousel Indicators (opsional, bisa dihapus jika tidak pakai carousel) -->
          <div class="text-center mt-4">
            <span class="carousel-indicator active"></span>
            <span class="carousel-indicator"></span>
            <span class="carousel-indicator"></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Why Choose Us Section -->
  <div class="row mb-5" id="services">
    <div class="col-12">
      <div class="card border-0 shadow-lg position-relative overflow-hidden"
           style="background: linear-gradient(135deg, #003d7a 0%, #004d99 100%);">

        <!-- Decorative Wave Shape -->
        <div class="position-absolute"
             style="bottom: -50px; right: -100px; width: 500px; height: 500px;
                    background: rgba(255, 255, 255, 0.03);
                    border-radius: 50%; z-index: 0;"></div>

        <div class="position-absolute"
             style="top: -100px; right: 20%; width: 300px; height: 300px;
                    background: rgba(255, 255, 255, 0.02);
                    border-radius: 50%; z-index: 0;"></div>

        <!-- Content -->
        <div class="card-body py-5 px-4 position-relative" style="z-index: 1;">
          <h2 class="fw-bold mb-3" style="color: #FFD700; font-size: 2.2rem;">
            Mengapa Memilih Kami
          </h2>
          <p class="text-white mb-0" style="max-width: 700px; opacity: 0.95; font-size: 1.05rem; line-height: 1.8;">
            Kami adalah mitra terpercaya yang siap membantu Anda di era digital. Dengan konsultasi komprehensif, kami memastikan ide Anda teralisasi. Kami lebih dari sekedar penyedia teknologi, kami adalah partner Anda untuk perjalanan transformasi digital menuju kesuksesan bisnis yang berkelanjutan.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Feature Cards -->
  <div class="row g-4">
    <!-- Card 1 -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0 h-100 feature-card">
        <div class="card-body py-5 px-3 d-flex flex-column">
          <div class="mb-3">
            <div class="icon-wrapper mx-auto">
              <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="25" cy="25" r="25" fill="#E8F0FE"/>
                <path d="M25 15L30 20L25 25L20 20L25 15Z" fill="#4361EE"/>
                <circle cx="25" cy="30" r="5" fill="#4361EE"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 1.1rem;">Serial End to End</h5>
          <p class="text-muted mb-0 flex-grow-1" style="font-size: 0.9rem; line-height: 1.6;">
            Layanan lengkap dari perencanaan hingga implementasi, memastikan setiap tahap berjalan lancar untuk mencapai hasil yang optimal dan memuaskan.
          </p>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0 h-100 feature-card">
        <div class="card-body py-5 px-3 d-flex flex-column">
          <div class="mb-3">
            <div class="icon-wrapper mx-auto">
              <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="25" cy="25" r="25" fill="#E8F0FE"/>
                <circle cx="15" cy="25" r="4" fill="#4361EE"/>
                <circle cx="25" cy="25" r="4" fill="#4361EE"/>
                <circle cx="35" cy="25" r="4" fill="#4361EE"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 1.1rem;">Fleksibel & Skalabel</h5>
          <p class="text-muted mb-0 flex-grow-1" style="font-size: 0.9rem; line-height: 1.6;">
            Solusi yang dapat disesuaikan dengan kebutuhan bisnis Anda dan mudah dikembangkan seiring dengan pertumbuhan perusahaan Anda.
          </p>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0 h-100 feature-card">
        <div class="card-body py-5 px-3 d-flex flex-column">
          <div class="mb-3">
            <div class="icon-wrapper mx-auto">
              <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="25" cy="25" r="25" fill="#E8F0FE"/>
                <rect x="18" y="18" width="14" height="14" rx="2" fill="#4361EE"/>
                <path d="M22 25L24 27L28 23" stroke="white" stroke-width="2" fill="none"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 1.1rem;">Efesien & Optimal</h5>
          <p class="text-muted mb-0 flex-grow-1" style="font-size: 0.9rem; line-height: 1.6;">
            Kami mengoptimalkan setiap proses untuk menghemat waktu dan biaya operasional tanpa mengorbankan kualitas hasil akhir.
          </p>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0 h-100 feature-card">
        <div class="card-body py-5 px-3 d-flex flex-column">
          <div class="mb-3">
            <div class="icon-wrapper mx-auto">
              <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="25" cy="25" r="25" fill="#E8F0FE"/>
                <path d="M25 15L28 22L35 23L30 28L31 35L25 31L19 35L20 28L15 23L22 22L25 15Z" fill="#4361EE"/>
              </svg>
            </div>
          </div>
          <h5 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 1.1rem;">Inovatif & Kreatif</h5>
          <p class="text-muted mb-0 flex-grow-1" style="font-size: 0.9rem; line-height: 1.6;">
            Pendekatan kreatif dan inovatif kami memberikan solusi unik yang membedakan bisnis Anda dari para kompetitor.
          </p>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
/* Feature Card Hover Effect */
.feature-card {
  transition: all 0.3s ease;
  border-radius: 12px;
}

.feature-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 35px rgba(67, 97, 238, 0.15) !important;
}

/* Icon Wrapper */
.icon-wrapper {
  width: 70px;
  height: 70px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.feature-card:hover .icon-wrapper {
  transform: scale(1.1);
}

/* Carousel Indicators */
.carousel-indicator {
  display: inline-block;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background-color: #dee2e6;
  margin: 0 4px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.carousel-indicator.active {
  background-color: #1a1a1a;
  width: 30px;
  border-radius: 5px;
}

.carousel-indicator:hover {
  background-color: #6c757d;
}

/* Button Hover Effects */
.btn {
  transition: all 0.3s ease;
}

.btn-light:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.btn-outline-light:hover {
  background: rgba(255, 255, 255, 0.15);
  border-color: #fff;
  transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
  .card-body h1 {
    font-size: 2rem !important;
  }

  .card-body p {
    font-size: 1rem !important;
  }

  .feature-card {
    margin-bottom: 1rem;
  }
}

/* Smooth Scroll */
html {
  scroll-behavior: smooth;
}
</style>

@endsection