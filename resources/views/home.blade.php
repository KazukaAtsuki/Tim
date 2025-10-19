<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GenZys Digital Creatindo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fbff;
    }

    /* Navbar */
    .navbar {
      background: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    /* Hero Section */
    .hero {
      position: relative;
      background: url('{{ asset('assets/img/hero.jpg') }}') center/cover no-repeat;
      color: white;
      height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      flex-direction: column;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
    }

    .btn-main {
      background: linear-gradient(90deg, #0056d2, #007bff);
      border: none;
      color: white;
      padding: 10px 25px;
      border-radius: 6px;
      transition: 0.3s;
    }
    .btn-main:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    /* Section title */
    .section-title {
      text-align: center;
      margin: 70px 0 30px;
    }
    .section-title h2 {
      font-weight: 700;
      color: #0d47a1;
    }

    /* Clients logo */
    .client-logos img {
      max-height: 50px;
      margin: 0 25px;
      opacity: 0.8;
      transition: 0.3s;
    }
    .client-logos img:hover {
      opacity: 1;
      transform: scale(1.1);
    }

    /* Why Choose Us */
    .why-section {
      background: #e3f2fd;
      border-radius: 10px;
      padding: 40px;
      margin: 50px auto;
    }

    .why-item {
      text-align: center;
    }

    /* Products */
    .products-section {
      background: white;
      border-radius: 10px;
      padding: 50px;
      margin-bottom: 80px;
    }

    .product-category {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 15px;
    }

    .category-card {
      background: #f4f7ff;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      transition: 0.3s;
      border: 1px solid #e0e0e0;
    }

    .category-card:hover {
      background: #d9e7ff;
      transform: translateY(-5px);
    }

    footer {
      background: #0d47a1;
      color: white;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">GenZys Digital Creatindo</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Product</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Project</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="fw-bold">PT GenZys Digital Creatindo</h1>
      <p>Youthful enthusiasm is the power that gives birth to works full of imagination, bold and different.</p>
      <div class="mt-3">
        <a href="#" class="btn-main">Get Started</a>
        <a href="#" class="btn-main">Project yang kami selesaikan</a>
      </div>
    </div>
  </section>

  <!-- Clients Section -->
  <section class="text-center my-5">
    <p class="fw-semibold">Our Completed Project & Trusted By</p>

    <!-- Swiper Container -->
    <div class="swiper mySwiper mt-4">
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/mandiri.png') }}" alt="mandiri" class="client-logo" />
        </div>
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/syscal.png') }}" alt="syscal" class="client-logo" />
        </div>
        <div class="swiper-slide">
          <img src="{{ asset('assets/img/uob.png') }}" alt="uob" class="client-logo" />
        </div>
        <!-- Tambahkan slide lain jika perlu -->
      </div>
    </div>
  </section>


  <!-- Why Choose Us -->
  <section class="container why-section">
    <h3 class="fw-bold mb-3 text-primary">Mengapa Memilih Kami</h3>
    <p>Kami adalah solusi terbaik bagi perusahaan anda dalam menghadapi transformasi digital dengan layanan inovatif dan profesional.</p>

    <div class="row mt-4">
      <div class="col-md-3 why-item">
        <h6>Standard & Best Practice</h6>
        <p>Kami menggunakan metode pengembangan modern sesuai standar industri.</p>
      </div>
      <div class="col-md-3 why-item">
        <h6>Fleksibel & Solutif</h6>
        <p>Layanan kami menyesuaikan kebutuhan unik dari setiap klien.</p>
      </div>
      <div class="col-md-3 why-item">
        <h6>Efisien & Optimal</h6>
        <p>Solusi yang kami kembangkan berorientasi pada efisiensi dan hasil maksimal.</p>
      </div>
      <div class="col-md-3 why-item">
        <h6>Inovatif & Kreatif</h6>
        <p>Kami selalu menghadirkan ide baru dan solusi inovatif untuk klien kami.</p>
      </div>
    </div>
  </section>

  <!-- Our Products & Solutions -->
  <section class="container products-section">
    <div class="section-title">
      <h2>Our Products & Solutions</h2>
      <p>Empowering businesses with cutting-edge tools and solutions designed for scalability and innovation.</p>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="product-category">
          <div class="category-card">Infrastructure & Managed Services</div>
          <div class="category-card">Enterprise Digital Solutions</div>
          <div class="category-card">Integrated Monitoring Solutions</div>
          <div class="category-card">Custom Software Development</div>
          <div class="category-card">Data Acquisition & Processing</div>
          <div class="category-card">Mobile & Field Applications</div>
        </div>
      </div>

      <div class="col-md-8">
        <h5 class="fw-bold text-primary">Infrastructure & Managed Services</h5>
        <p>Layanan infrastruktur dan manajemen IT profesional.</p>
        <div class="mt-3">
          <img src="{{ asset('assets/img/managed.jpg') }}" alt="Managed Service" class="img-fluid rounded shadow-sm">
        </div>
        <a href="#" class="btn-main mt-4 d-inline-block">See More</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 PT GenZys Digital Creatindo. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 30,
      loop: true,
      autoplay: {
        delay: 2000,
        disableOnInteraction: false,
      },
      breakpoints: {
        320: { slidesPerView: 2 },
        768: { slidesPerView: 3 },
        1024: { slidesPerView: 4 },
      },
    });
  </script>

</body>

</html>
