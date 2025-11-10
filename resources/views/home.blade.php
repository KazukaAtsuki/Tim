<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GenZys Digital Creatindo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fbff;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 18px;
            color: #0d47a1 !important;
        }

        .navbar-nav .nav-link {
            color: #333 !important;
            font-weight: 500;
            margin-left: 25px;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #0d47a1 !important;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            background: linear-gradient(135deg, rgba(13, 71, 161, 0.7), rgba(0, 123, 255, 0.6)),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23f0f4ff" width="1200" height="600"/><circle cx="100" cy="100" r="80" fill="%23e3f2fd" opacity="0.5"/><circle cx="1100" cy="500" r="100" fill="%23bbdefb" opacity="0.3"/></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            flex-direction: column;
            margin-top: 60px;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="1200" height="600" fill="none"/><rect width="1200" height="600" fill="url(%23grid)"/></svg>');
            opacity: 0.5;
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.95;
            line-height: 1.6;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .btn-main {
            background: linear-gradient(90deg, #003d7a, #0056d2);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 10px;
            display: inline-block;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 86, 210, 0.3);
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0, 86, 210, 0.5);
            background: linear-gradient(90deg, #0056d2, #007bff);
            color: white;
        }

        /* ===== CLIENTS SECTION ===== */
        .clients-section {
            padding: 60px 0;
            background: white;
        }

        .clients-section p {
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .client-swiper {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px 0;
        }

        .client-swiper .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .client-swiper img {
            max-width: 140px;
            height: auto;
            filter: grayscale(80%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .client-swiper img:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.1);
        }

        .swiper-pagination-bullet {
            background: #0d47a1 !important;
        }

        /* ===== WHY CHOOSE US ===== */
        .why-section {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-radius: 12px;
            padding: 50px;
            margin: 80px auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .why-section h3 {
            color: #0d47a1;
            margin-bottom: 15px;
        }

        .why-section > p {
            color: #555;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .why-item {
            text-align: center;
            padding: 20px;
            transition: 0.3s;
        }

        .why-item h6 {
            color: #0d47a1;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .why-item p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ===== PRODUCTS SECTION ===== */
        .products-section {
            background: white;
            border-radius: 12px;
            padding: 60px;
            margin-bottom: 80px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: 800;
            color: #0d47a1;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #666;
            font-size: 16px;
        }

        .product-category {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .category-card {
            background: linear-gradient(135deg, #f4f7ff, #e8f1ff);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            font-size: 14px;
            color: #0d47a1;
            transition: all 0.3s;
            border: 1px solid #d9e7ff;
            cursor: pointer;
        }

        .category-card:hover {
            background: linear-gradient(135deg, #d9e7ff, #c5deff);
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(13, 71, 161, 0.15);
        }

        .product-content h5 {
            color: #0d47a1;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .product-content p {
            color: #666;
            margin-bottom: 20px;
        }

        .product-content img {
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* ===== FOOTER ===== */
        footer {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            text-align: center;
            padding: 30px 0;
            margin-top: 80px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero {
                margin-top: 50px;
                height: auto;
                padding: 60px 20px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }

            .btn-main {
                padding: 12px 24px;
                font-size: 14px;
                margin: 5px;
                display: block;
                width: 90%;
                margin-left: auto;
                margin-right: auto;
            }

            .why-section {
                padding: 30px;
                margin: 50px 20px;
            }

            .products-section {
                padding: 30px;
                margin-bottom: 50px;
            }

            .section-title h2 {
                font-size: 28px;
            }

            .product-category {
                grid-template-columns: 1fr;
            }

            .navbar-nav .nav-link {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">GenZys Digital Creatindo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#product">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About US</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#project">Project</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>PT GenZys Digital Creatindo</h1>
            <p>Youthful enthusiasm is the power that gives birth to works full of imagination, bold and different.</p>
            <div class="mt-4">
                <a href="#" class="btn-main">Get Started</a>
                <a href="#" class="btn-main">Lihat Project Kami</a>
            </div>
        </div>
    </section>

    <!-- CLIENTS SECTION -->
    <section class="clients-section text-center my-5">
        <div class="container">
          <p class="fw-semibold mb-4">Our Completed Project & Trusted By</p>
          <div class="swiper client-swiper">
            <div class="swiper-wrapper">
              <!-- Client 1 -->
              <div class="swiper-slide">
                <img src="assets/img/mandirisekuritas.png" alt="Client 1" class="img-fluid" />
              </div>
              <!-- Client 2 -->
              <div class="swiper-slide">
                <img src="assets/img/syscal.png" alt="Client 2" class="img-fluid" />
              </div>
              <!-- Client 3 -->
              <div class="swiper-slide">
                <img src="assets/img/bankmuamalat.png" alt="Client 3" class="img-fluid" />
              </div>
              <!-- Client 4 -->
              <div class="swiper-slide">
                <img src="assets/img/btn.png" alt="Client 4" class="img-fluid" />
              </div>
              <!-- Client 5 -->
              <div class="swiper-slide">
                <img src="assets/img/ptborneo.png" alt="Client 5" class="img-fluid" />
              </div>
            </div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </section>


    <!-- WHY CHOOSE US -->
    <section class="container why-section" id="about">
        <h3>Mengapa Memilih Kami</h3>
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

    <!-- PRODUCTS SECTION -->
    <section class="container products-section" id="product">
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

            <div class="col-md-8 product-content">
                <h5>Infrastructure & Managed Services</h5>
                <p>Layanan infrastruktur dan manajemen IT profesional yang dirancang untuk meningkatkan efisiensi operasional perusahaan Anda.</p>
                <div class="mt-3 mb-3">
                    <img src="https://via.placeholder.com/500x300?text=Infrastructure" alt="Managed Service" class="img-fluid">
                </div>
                <a href="#" class="btn-main">See More</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2025 PT GenZys Digital Creatindo. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        const swiper = new Swiper('.client-swiper', {
            loop: true,
            spaceBetween: 30,
            slidesPerView: 1,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });
    </script>

</body>
</html>