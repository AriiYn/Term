<style>
    /* CSS untuk Kotak Statistik */
.small-box {
    border-radius: 10px; /* Melengkungkan sudut kotak */
    background-color: #007bff; /* Warna latar belakang biru */
    color: #fff; /* Warna teks putih */
}

.small-box .inner {
    padding: 5px; /* Ruang bantalan di dalam kotak */
}

.small-box .icon {
    font-size: 45px; /* Ukuran ikon */
    text-align: right;
    padding-right: 15px;
}

.small-box .icon i {
    color: #fff; /* Warna ikon putih */
}

</style>

<main id="main" class="main">
    @if (session('success'))
    <div class="mt-4 ms-3 me-3 alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <div class="pagetitle">
      <h1>Dashboard</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Dashboard">Dashboard</a></li>
        </nav>
      </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                @if (auth()->user()->level == 'Admin')
                <div class="col-lg-3 col-6">
                    <!-- small box 1 -->
                    <a href="/dataPetugas">
                        <div class="small-box bg-succsess">
                            <div class="inner">
                                <div class="icon">
                                    <i class="bi bi-diagram-3"></i>
                                </div>
                                <h3>-</h3>
                                <p>Data Petugas</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-6">
                  <!-- small box 1 -->
                  <a href="/dataPetugas">
                      <div class="small-box bg-warning">
                          <div class="inner">
                              <div class="icon">
                                  <i class="bi bi-diagram-3"></i>
                              </div>
                              <h3>-</h3>
                              <p>Data Validasi</p>
                          </div>
                      </div>
                  </a>
              </div>

                @elseif (auth()->user()->level == 'Petugas')
                <!-- small box 2 -->
                <div class="col-lg-3 col-6">
                    <a href="/databus">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <div class="icon">
                                    <i class="bi bi-bus-front"></i>
                                </div>
                                <h3>{{ $jumlahBus }}</h3>
                                <p>Data Bus</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- small box 2 -->
                <div class="col-lg-3 col-6">
                    <a href="/rekap">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <div class="icon">
                                    <i class="bi bi-bookmark"></i>
                                </div>
                                <h3>{{ $jumlahRekap }}</h3>
                                <p>Data Rekap Bus</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- small box 2 -->
                <div class="col-lg-3 col-6">
                    <a href="/datapenumpang">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <div class="icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <h3>{{ $jumlahPenumpang }}</h3>
                                <p>Data Penumpang</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- small box 2 -->
                <div class="col-lg-3 col-6">
                    <a href="/kelolaevent">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <div class="icon">
                                    <i class="bi bi-file-bar-graph"></i>
                                </div>
                                <h3>{{ $jumlahEvent }}</h3>
                                <p>Data Event Tahunan</p>
                            </div>
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>


            <!-- ./col -->

  </main><!-- End #main -->
