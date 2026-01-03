@include('masyarakat.header')
@include('laporan.navbar')

@yield('content')

<style>
    /* Global Theme */
    :root {
        --primary: #4154f1;
        --secondary: #012970;
        --bg-light: #f6f9ff;
    }

    /* Hero Section Re-Design */
    .report-hero {
        background: linear-gradient(135deg, rgba(65, 84, 241, 0.05) 0%, rgba(255, 255, 255, 1) 100%);
        padding: 120px 0 60px;
        position: relative;
    }

    .report-hero h1 {
        font-size: 42px;
        font-weight: 800;
        color: var(--secondary);
        letter-spacing: -1px;
    }

    .report-hero p {
        font-size: 18px;
        color: #5e5e5e;
        margin-bottom: 30px;
    }

    /* Contact Card Style */
    .contact-info-card {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(1, 41, 112, 0.06);
        height: 100%;
        transition: 0.3s;
        border: 1px solid #eef2ff;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .contact-info-card:hover {
        transform: translateY(-10px);
        border-color: var(--primary);
    }

    .contact-info-card i {
        font-size: 40px;
        color: var(--primary);
        background: #f0f3ff;
        width: 80px;
        height: 80px;
        line-height: 80px;
        border-radius: 50%;
        margin-bottom: 20px;
    }

    /* Form Design */
    .report-form-container {
        background: #fff;
        padding: 50px;
        border-radius: 25px;
        box-shadow: 0 15px 50px rgba(1, 41, 112, 0.1);
    }

    .form-group-custom {
        margin-bottom: 20px;
    }

    .form-control-custom {
        border-radius: 12px !important;
        border: 2px solid #e9ecef !important;
        padding: 15px !important;
        transition: 0.3s !important;
    }

    .form-control-custom:focus {
        border-color: var(--primary) !important;
        box-shadow: 0 5px 15px rgba(65, 84, 241, 0.1) !important;
    }

    .btn-submit-report {
        background: var(--primary);
        color: #fff;
        padding: 15px 40px;
        border-radius: 50px;
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        width: 100%;
        margin-top: 20px;
    }

    .btn-submit-report:hover {
        background: var(--secondary);
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(1, 41, 112, 0.2);
    }

    /* Footer Styles */
    .footer-custom {
        background: var(--secondary);
        color: #fff;
        padding: 60px 0 30px;
        margin-top: 80px;
    }

    .footer-top h4 {
        font-weight: 700;
        margin-bottom: 20px;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
    }

    .footer-links ul li {
        padding: 10px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .footer-links ul li a {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
    }
</style>

<section class="report-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif
                <h1>Laporan Pelayanan</h1>
                <p>Suara Anda sangat berarti bagi kami. Sampaikan kritik, saran, atau keluhan Anda untuk mewujudkan <strong>Terminal Pondok Cabe</strong> yang lebih baik.</p>
                <a href="#contact-section" class="btn btn-primary btn-lg px-4 py-3 rounded-pill shadow">Mulai Melapor <i class="bi bi-pencil-square ms-2"></i></a>
            </div>
            <div class="col-lg-6 text-center" data-aos="zoom-in">
                <img src="{{ asset('FlexStart') }}/assets/img/features-3.png" class="img-fluid" alt="Reporting Illustration" style="max-height: 450px;">
            </div>
        </div>
    </div>
</section>

<section id="contact-section" class="py-5" style="background: #f8fbff;">
    <div class="container" data-aos="fade-up">
        
        <div class="row gy-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg" style="border-radius: 25px; overflow: hidden;">
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <h3 class="fw-bold" style="color: #012970;">Formulir Laporan</h3>
                            <p class="text-muted">Sampaikan aspirasi Anda untuk pelayanan yang lebih baik.</p>
                            <div style="width: 60px; height: 5px; background: #4154f1; border-radius: 5px;"></div>
                        </div>

                        <form method="POST" action="{{ route('laporan.store') }}" class="php-email-form">
                            @csrf
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="nama_pelapor" class="form-control" id="floatingNama" placeholder="Nama Lengkap" required style="border-radius: 12px;">
                                        <label for="floatingNama">Nama Lengkap</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="kontak" class="form-control" id="floatingKontak" placeholder="WhatsApp / Email" required style="border-radius: 12px;">
                                        <label for="floatingKontak">Kontak No telp</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <select class="form-select py-3" name="tipe" id="tipeSelectMain" style="border-radius: 12px; border: 1px solid #ced4da;">
                                        <option disabled selected>--- Pilih Kategori Laporan ---</option>
                                        <option value="Kritik">Kritik</option>
                                        <option value="Saran">Saran</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="pesan" id="pesanMain" class="form-control" placeholder="Isi laporan" style="height: 150px; border-radius: 12px;" disabled required maxlength="255"></textarea>
                                        <label for="pesanMain" id="labelPesanText">Pilih kategori terlebih dahulu...</label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow" style="border-radius: 12px; background: #4154f1; border: none; transition: 0.3s;">
                                        KIRIM LAPORAN SEKARANG <i class="bi bi-send ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 25px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="fw-bold m-0" style="color: #012970;"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>Lokasi Terminal</h5>
                    </div>
                    <div class="card-body p-0">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.2761174882976!2d106.75197877586966!3d-6.35829556220412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69efe2fc5d13a1%3A0xa19c550fcd0b616f!2sTerminal%20Pondok%20Cabe!5e0!3m2!1sid!2sid!4v1767419928499!5m2!1sid!2sid" 
                            width="100%" 
                            height="100%" 
                            style="border:0; min-height: 450px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="card-footer bg-white border-0 p-4">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-info-circle me-1"></i> Jl. Kemiri Raya, Pondok Cabe Udik, Kec. Pamulang, Kota Tangerang Selatan, Banten 15418.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tipeSelect = document.getElementById('tipeSelectMain');
        const pesanTextarea = document.getElementById('pesanMain');
        const labelPesan = document.getElementById('labelPesanText');

        tipeSelect.addEventListener('change', function() {
            pesanTextarea.removeAttribute("disabled");
            if (this.value === 'Saran') {
                labelPesan.innerHTML = 'Masukkan saran Anda di sini...';
                pesanTextarea.placeholder = 'Contoh: Mohon penambahan kursi di ruang tunggu...';
            } else {
                labelPesan.innerHTML = 'Masukkan kritik Anda di sini...';
                pesanTextarea.placeholder = 'Contoh: Kebersihan toilet mohon ditingkatkan...';
            }
        });
    });
</script>

@include('masyarakat.footer')