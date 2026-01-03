@include('masyarakat.header')
@include('event.navbar')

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
                <h1 data-aos="fade-up">DATA LEBARAN DAN NATARU</h1>
                <h2 data-aos="fade-up" data-aos-delay="400">Data Penumpang Libur Lebaran Dan Nataru <strong
                        style="color: #012970;">Terminal Tipe A Pondok Cabe</strong>
                </h2>
                <div data-aos="fade-up" data-aos-delay="600">
                    <div class="text-center text-lg-start">
                        <a href="#data"
                            class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                            <span><b>LIHAT DATA</b></span>
                            <i class="bi bi-hand-index-thumb"></i>
                        </a>
                        <a href="#jumlah"
                            class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                            <span><b>KESELURUHAN DATA</b></span>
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
<section id="data" class="services">

    <div class="container" data-aos="fade-up">

            <div class="section-header">
                <p>DATA PENUMPANG PADA LIBUR LEBARAN DAN NATARU</p>
            </div>
            <div class="row gy-4">
            <!-- Chart Lebaran -->
            <div class="chart-container">
                <canvas id="barChartLebaran"></canvas>
            </div>
            
            <!-- Chart Nataru -->
            <div class="chart-container">
                <canvas id="barChartNataru"></canvas>
            </div>
        </div>
    </div>

</section><!-- End Services Section -->

<!-- ======= Services Section ======= -->
<section id="jumlah" class="services">

    <div class="container" data-aos="fade-up">

            <div class="section-header">
                <p>JUMLAH JURUSAN DAN BIS DENGAN PENUMPANG TERBANYAK</p>
            </div>

            <div class="row gy-4">
                <!-- small box 1 -->
                    <div class="small-box bg-succsess">
                        <div class="inner">
                            <div class="icon">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <h3>{{ $result->jurusan }}</h3>
                            <p>JURUSAN DENGAN PENUMPANG TERBANYAK</p>
                        </div>
                    </div>

                <!-- small box 2 -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <div class="icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h3>{{ $busTerbanyak->nama_bus }}</h3>
                        <p>BUS DENGAN PENUMPANG TERBANYAK</p>
                    </div>
                </div>

                <!-- small box 3 -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <div class="icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h3>{{ $totalPenumpangLebaran }}</h3>
                        <p>JUMLAH SELURUH PENUMPANG LEBARAN</p>
                    </div>
                </div>

                <!-- small box 4 -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <div class="icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h3>{{ $totalPenumpangNataru }}</h3>
                        <p>JUMLAH SELURUH PENUMPANG NATAL DAN TAHUN BARU</p>
                    </div>
                </div>
            </div>

    </div>

</section><!-- End Services Section -->

</div>

</div>

</div>

</section><!-- End Contact Section -->

<script src="{{ asset('https://cdn.jsdelivr.net/npm/chart.js') }}"></script>

<script>
    // Data untuk chart Lebaran
var dataLebaran = {
    labels: JSON.parse('{!! $labels !!}'),
    datasets: [
        {
            label: 'Jumlah Penumpang Libur Lebaran',
            data: JSON.parse('{!! $data !!}'),
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }
    ]
};

// Data untuk chart Nataru
var dataNataru = {
    labels: JSON.parse('{!! $labelsNataru !!}'),
    datasets: [
        {
            label: 'Jumlah Penumpang Natal dan Tahun Baru',
            data: JSON.parse('{!! $dataNataru !!}'),
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }
    ]
};

var options = {
    scales: {
        y: {
            beginAtZero: true
        }
    }
};

// Inisialisasi chart Lebaran
var ctxLebaran = document.getElementById('barChartLebaran').getContext('2d');
var chartLebaran = new Chart(ctxLebaran, {
    type: 'bar',
    data: dataLebaran,
    options: options
});

// Inisialisasi chart Nataru
var ctxNataru = document.getElementById('barChartNataru').getContext('2d');
var chartNataru = new Chart(ctxNataru, {
    type: 'bar',
    data: dataNataru,
    options: options
});

</script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
@include('masyarakat.footer')
