@include('officer.header')
@include('officer.navbar')
@include('officer.sidebar')
@include('officer.footer')

  <main id="main" class="main">
    <section class="section profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form class="forms-sample" method="post" action="{{ route('rekap.update', $rekap->id) }}" enctype="multipart/form-data">
                            @method('put')
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nama Bus</label>
                                        <input class="form-control" name="nama_bus" id="nama_bus" type="text" placeholder="Masukkan Nama Bus ..." value="{{ old('nama_bus', $rekap->nama_bus ) }}" required autofocus>
                                        @error('nama_bus')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="bulan" class="form-control-label">Bulan</label>
                                        <select class="form-control" name="bulan" id="bulan" required>
                                            <option value="Januari" {{ old('bulan', $rekap->bulan) === 'Januari' ? 'selected' : '' }}>Januari</option>
                                            <option value="Februari" {{ old('bulan', $rekap->bulan) === 'Februari' ? 'selected' : '' }}>Februari</option>
                                            <option value="Maret" {{ old('bulan', $rekap->bulan) === 'Maret' ? 'selected' : '' }}>Maret</option>
                                            <option value="April" {{ old('bulan', $rekap->bulan) === 'April' ? 'selected' : '' }}>April</option>
                                            <option value="Mei" {{ old('bulan', $rekap->bulan) === 'Mei' ? 'selected' : '' }}>Mei</option>
                                            <option value="Juni" {{ old('bulan', $rekap->bulan) === 'Juni' ? 'selected' : '' }}>Juni</option>
                                            <option value="Juli" {{ old('bulan', $rekap->bulan) === 'Juli' ? 'selected' : '' }}>Juli</option>
                                            <option value="Agustus" {{ old('bulan', $rekap->bulan) === 'Agustus' ? 'selected' : '' }}>Agustus</option>
                                            <option value="September" {{ old('bulan', $rekap->bulan) === 'September' ? 'selected' : '' }}>September</option>
                                            <option value="Oktober" {{ old('bulan', $rekap->bulan) === 'Oktober' ? 'selected' : '' }}>Oktober</option>
                                            <option value="November" {{ old('bulan', $rekap->bulan) === 'November' ? 'selected' : '' }}>November</option>
                                            <option value="Desember" {{ old('bulan', $rekap->bulan) === 'Desember' ? 'selected' : '' }}>Desember</option>
                                        </select>
                                        @error('bulan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Jumlah</label>
                                        <input class="form-control" name="jumlah" id="jumlah" type="number" placeholder="Masukkan Jumlah ..." value="{{ old('jumlah', $rekap->jumlah) }}" required>
                                        @error('jumlah')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <hr class="horizontal dark">
                            <div class="d-flex justify-content-end mt-4">
                                <a href="javascript:history.back()" class="btn btn-danger btn-sm me-3">Kembali</a>
                                <button class="btn btn-primary btn-sm me-3">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
