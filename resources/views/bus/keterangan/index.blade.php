@include('masyarakat.header')
@include('bus.keterangan.navbar')

@yield('content')

<section id="about" class="about">

        <div class="container" data-aos="fade-up" style="background-image: url('');">
          <div class="row gx-0">

                    <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up"
                        data-aos-delay="200">
                        <div class="content">
                            <h2>{{ $bus->nama_bus }}</h2>
                            <p>
                                {{ $bus->jurusan }}
                            </p>
                            <p>
                                {{ $bus->kelas }}
                            </p>
                            <h2>Jumlah Penumpang Angkutan Lebaran dan Nataru</h2>
                            <!-- small box 1 -->
                            <div class="row">
                            @foreach ($penumpang as $item)
                            <div class="col-lg-3 col-6" >
                                    <div class="small-box bg-warning">
                                        <div class="inner">
                                            <div class="icon">
                                                <i class="bi bi-people"></i>
                                            </div>
                                            <h3>{{ $item ? $item->jumlah_penumpang : $item->jumlah_penumpang }}</h3>
                                            <p>{{ $item ? $item->jurusan : $item->jurusan }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <canvas id="barChart" width="100" height="50"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
                        <div class="slider-container">
                            <div class="slider">
                                <img src="{{ asset('img/'.$bus->foto) }}"
                                    class="img-fluid custom-rounded" alt="" width="1000px">
                                <!-- Tambahkan lebih banyak gambar di sini sesuai kebutuhan -->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section><!-- End About Section -->
</div>

</div>

</div>

<script>
    // Data untuk diagram batang
    var data = {
        labels: JSON.parse('{!! $labels !!}'),
        datasets: [
            {
                label: 'Jumlah Bus Perbulan',
                data: JSON.parse('{!! $data !!}'),
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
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

    // Inisialisasi diagram batang
    var ctx = document.getElementById('barChart').getContext('2d');
    var myBarChart = new Chart(ctx, {
        type: 'bar',
        data: data,
        options: options
    });
</script>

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
