@include('masyarakat.header')
@include('bus.navbar')

@yield('content')
<!-- ======= Hero Section ======= -->
<section id="hero" class="hero d-flex align-items-center container-head">
    {{-- <div class="container">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up" style="color:rgb(69, 87, 245);">LAPORAN PELAYANAN</h1>
                    <h2 data-aos="fade-up" data-aos-delay="400"><b>Laporkan Kritik Dan Saran</b></h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="#contact" class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                            <span>Laporkan</span>
                            <i class="bi bi-arrow-down"></i>
                            </a>
                        </div>
                    </div>
                </div>
                </div>
            </div> --}}
    <div class="container">
        <div class="row">
            <div class="col-lg-6 d-flex flex-column justify-content-center">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <h1 data-aos="fade-up">DAFTAR BUS</h1>
                <h2 data-aos="fade-up" data-aos-delay="400">Daftar Nama Bus Yang Tersedia <strong
                        style="color: #012970;">Terminal Tipe A Pondok Cabe</strong>
                </h2>
                <div data-aos="fade-up" data-aos-delay="600">
                    <div class="text-center text-lg-start">
                        <a href="#daftar"
                            class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                            <span><b>LIHAT BUS</b></span>
                            <i class="bi bi-hand-index-thumb"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200">
                <img src="{{ asset('FlexStart') }}/assets/img/features-4.png" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>

<!-- ======= Services Section ======= -->
<section id="daftar" class="services">

    <div class="container" data-aos="fade-up">

            <div class="section-header">
                <p>DAFTAR PO BUS DI TERMINAL PONDOK CABE</p>
            </div>
            <form class="d-flex" role="search" action="/daftar" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari Nama Bus" aria-label="Search">
                <button class="btn btn-outline-info" type="submit">Search</button>
            </form>

        <div class="row gy-4">

            @foreach ($bus as $item)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-box blue">
                        <img src="{{ asset('img/' . $item->foto) }}" alt="" width="300" height="200">
                        <h3>{{ $item->nama_bus }}</h3>
                        <p>{{ $item->jurusan }}</p>
                        <a href="{{ route('daftar.show', $item->id) }}" class="read-more"><span>Info Selengkapnya</span> <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

</section><!-- End Services Section -->

</div>

</div>

</div>

</section><!-- End Contact Section -->


<script>
    const tipeSelect = document.getElementById('tipeSelect');
    const pesanTextarea = document.getElementById('pesanTextarea');

    tipeSelect.addEventListener('change', function() {
        const selectedOption = tipeSelect.value;
        let label = '';

        if (selectedOption === 'Saran') {
            label = 'Masukkan Saran Anda';
        } else if (selectedOption === 'Kritik') {
            label = 'Masukkan Kritik Anda';
        } else {
            label = 'Masukkan Laporan Anda';
        }

        pesanTextarea.setAttribute('placeholder', label);
        document.querySelector('label[for="floatingTextarea"]').textContent = label;
    });

    document.addEventListener("DOMContentLoaded", function() {
        var tipeSelect = document.getElementById("tipeSelect");
        var pesanTextarea = document.getElementById("pesanTextarea");

        tipeSelect.addEventListener("change", function() {
            if (tipeSelect.value === "Saran" || tipeSelect.value === "Kritik") {
                pesanTextarea.removeAttribute("disabled");
            } else {
                pesanTextarea.setAttribute("disabled", "true");
                pesanTextarea.value = ""; // Mengosongkan pesan jika tipe tidak dipilih
            }
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
@include('masyarakat.footer')
