<style>
    /* Konfigurasi Tema & Warna */
    :root {
        --primary-blue: #4154f1;
        --dark-navy: #012970;
        --soft-bg: #f8fbff;
        --glass: rgba(255, 255, 255, 0.9);
    }

    /* Hero Section - Full Visual */
    .container-head {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 140px 0;
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
    }

    /* Overlay untuk keterbacaan teks tanpa menutup foto */
    .hero::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
        z-index: 1;
    }

    .hero .container {
        position: relative;
        z-index: 2;
    }

    .hero h1 {
        font-size: 50px;
        font-weight: 800;
        color: var(--dark-navy) !important;
        margin-bottom: 15px;
    }

    .hero h2 {
        font-size: 20px;
        color: #555 !important;
        margin-bottom: 30px;
        letter-spacing: 1px;
    }

    /* Frame Foto & Video */
    .custom-rounded {
        border-radius: 24px !important;
        border: 8px solid #fff !important;
        box-shadow: 0 15px 45px rgba(0,0,0,0.1) !important;
        transition: transform 0.3s ease;
        object-fit: cover;
    }

    .custom-rounded:hover {
        transform: scale(1.02);
    }

    /* Slider Container */
    .slider-container {
        width: 100%;
        overflow: hidden;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .slider {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slider img {
        flex: 0 0 100%;
        width: 100%;
        height: 400px; /* Ukuran seragam */
        object-fit: cover;
    }

    /* Feature Box (Fasilitas) */
    .feature-box {
        padding: 25px;
        background: #fff;
        border-radius: 18px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        border: 1px solid #edf2f7;
        height: 100%;
    }

    .feature-box:hover {
        background: var(--primary-blue);
        transform: translateY(-5px);
    }

    .feature-box:hover h3, .feature-box:hover i {
        color: #fff !important;
    }

    .feature-box i {
        font-size: 28px;
        color: var(--primary-blue);
        margin-right: 15px;
        transition: 0.3s;
    }

    .feature-box h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
        color: var(--dark-navy);
        transition: 0.3s;
    }

    /* Portfolio/Gallery Wrap */
    .portfolio-wrap {
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }

    /* Blog Card */
    .post-box {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
        transition: 0.3s;
    }

    .post-box:hover {
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }

    .post-img img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
</style>

<body>

    <section id="hero" class="hero d-flex align-items-center container-head"
        style="background-image:url('{{ asset('FlexStart') }}/assets/img/terminal/19.png')">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up">Selamat Datang Di Halaman Terminal <span style="color: var(--primary-blue)">Tipe A Pondok Cabe</span></h1>
                    <h2 data-aos="fade-up" data-aos-delay="400"><b>KAMI SIAP MELAYANI ANDA DENGAN SENANG HATI</b></h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="#about" class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <span><b>EKSPLORASI</b></span>
                                <i class="bi bi-arrow-right-short" style="font-size: 24px"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main id="main">
        <section id="about" class="about" style="background: var(--soft-bg); padding: 80px 0;">
            <div class="container" data-aos="fade-up">
                <div class="row gx-0 align-items-center">
                    <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="content" style="padding: 40px;">
                            <h3 style="color: var(--primary-blue); font-weight: 700;">Kenal Lebih Dekat</h3>
                            <h2 style="color: var(--dark-navy); font-weight: 800; margin-bottom: 20px;">Dimana Lokasi Terminal ?</h2>
                            <p style="font-size: 17px; line-height: 1.8;">
                                Terminal Pondok Cabe merupakan Terminal Penumpang Tipe A yang terletak di Jalan Kemiri
                                Raya, Pondok Cabe Udik, Pamulang, Kota Tangerang Selatan. Terminal Pondok Cabe memiliki
                                luas 25.995 meter persegi.
                            </p>
                            <div class="text-center text-lg-start mt-4">
                                <a href="#features" class="btn-read-more d-inline-flex align-items-center justify-content-center align-self-center">
                                    <span>Fasilitas</span>
                                    <i class="bi bi-list-stars ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="zoom-out" data-aos-delay="200">
                        <div class="slider-container">
                            <div class="slider">
                                <img src="{{ asset('FlexStart') }}/assets/img/terminal/1.jpeg" alt="Foto 1">
                                <img src="{{ asset('FlexStart') }}/assets/img/terminal/4.jpeg" alt="Foto 4">
                                <img src="{{ asset('FlexStart') }}/assets/img/terminal/2.jpeg" alt="Foto 2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features" style="padding: 80px 0;">
            <div class="container" data-aos="fade-up">
                <header class="section-header text-center mb-5">
                    <p style="font-size: 32px; font-weight: 800; color: var(--dark-navy);">Ada Fasilitas Apa Saja ?</p>
                </header>

                <div class="row">
                    <div class="col-lg-6 mt-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <div class="video-box">
                            <video controls autoplay loop muted class="img-fluid custom-rounded w-100">
                                <source src="{{ asset('FlexStart') }}/assets/img/terminal/2.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-5 mt-lg-0 d-flex">
                        <div class="row align-self-center gy-4">
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200"><div class="feature-box"><i class="bi bi-megaphone"></i><h3>Pos Pengaduan</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300"><div class="feature-box"><i class="bi bi-p-circle"></i><h3>Area Parkir</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400"><div class="feature-box"><i class="bi bi-ticket-perforated"></i><h3>Ruang Tiket</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500"><div class="feature-box"><i class="bi bi-heart-pulse"></i><h3>Ruang Laktasi</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="600"><div class="feature-box"><i class="bi bi-droplet"></i><h3>Toilet</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="700"><div class="feature-box"><i class="bi bi-clock-history"></i><h3>Ruang Tunggu</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="800"><div class="feature-box"><i class="bi bi-moon-stars"></i><h3>Musholla</h3></div></div>
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="900"><div class="feature-box"><i class="bi bi-hospital"></i><h3>Ruang Kesehatan</h3></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="portfolio" class="portfolio" style="background: var(--soft-bg); padding: 80px 0;">
            <div class="container" data-aos="fade-up">
                <header class="section-header text-center mb-5">
                    <h2 style="color: var(--primary-blue)">Galeri Terminal</h2>
                    <p style="font-size: 30px; font-weight: 800; color: var(--dark-navy);">Suasana Terminal</p>
                </header>

                <div class="row gy-4 portfolio-container" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('FlexStart') }}/assets/img/terminal/1.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Terminal</h4>
                                <div class="portfolio-links"><a href="{{ asset('FlexStart') }}/assets/img/terminal/1.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Terminal"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('FlexStart') }}/assets/img/terminal/3.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Terminal Side</h4>
                                <div class="portfolio-links"><a href="{{ asset('FlexStart') }}/assets/img/terminal/3.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Terminal Side"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="FlexStart/assets/img/terminal/6.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Parking Area</h4>
                                <div class="portfolio-links"><a href="FlexStart/assets/img/terminal/6.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Parking Area"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('FlexStart') }}/assets/img/terminal/7.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Lobby</h4>
                                <div class="portfolio-links"><a href="{{ asset('FlexStart') }}/assets/img/terminal/7.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Lobby"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('FlexStart') }}/assets/img/terminal/8.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Waiting Room</h4>
                                <div class="portfolio-links"><a href="{{ asset('FlexStart') }}/assets/img/terminal/8.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Waiting Room"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 portfolio-item">
                        <div class="portfolio-wrap">
                            <img src="FlexStart/assets/img/terminal/5.jpeg" class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Parking Area 2</h4>
                                <div class="portfolio-links"><a href="FlexStart/assets/img/terminal/5.jpeg" data-gallery="portfolioGallery" class="portfokio-lightbox" title="Parking Area 2"><i class="bi bi-plus"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="blog" class="recent-blog-posts" style="padding: 80px 0;">
            <div class="container" data-aos="fade-up">
                <header class="section-header text-center mb-5">
                    <h2 style="color: var(--primary-blue)">Blog</h2>
                    <p style="font-size: 30px; font-weight: 800; color: var(--dark-navy);">Berita Terminal Terkini</p>
                </header>

                <div class="row">
                    @php $counter = 0; @endphp
                    @foreach ($berita as $row)
                        @if ($counter < 3)
                            <div class="col-lg-4">
                                <div class="post-box">
                                    <div class="post-img">
                                        <img src="{{ asset('img/' . $row->foto) }}" class="img-fluid" alt="">
                                    </div>
                                    <div class="p-4">
                                        <span class="post-date text-primary" style="font-weight: 600;">{{ \Carbon\Carbon::parse($row->tgl)->format('d M Y') }}</span>
                                        <h3 class="post-title" style="font-size: 20px; font-weight: 700; margin-top: 10px; color: var(--dark-navy);">{{ $row->judul }}</h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @php $counter++; @endphp
                    @endforeach
                </div>
            </div>
        </section>

    </main>

    <script>
        // JS Slider yang lebih cerdas
        const slider = document.querySelector('.slider');
        let currentSlide = 0;
        const totalSlides = slider.children.length;

        function updateSlider() {
            const width = slider.clientWidth;
            slider.style.transform = `translateX(${-currentSlide * width}px)`;
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        setInterval(nextSlide, 4000);
        window.addEventListener('resize', updateSlider);
    </script>
</body>