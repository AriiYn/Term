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
                        <form class="forms-sample" method="post" action="{{ route('kelolaevent.update', $event->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_event" class="form-control-label">Nama Event</label>
                                        <select class="form-control" name="nama_event" id="nama_event" required>
                                            <option value="Lebaran" {{ old('nama_event', $event->nama_event) === 'Lebaran' ? 'selected' : '' }}>Lebaran</option>
                                            <option value="Nataru" {{ old('nama_event', $event->nama_event) === 'Nataru' ? 'selected' : '' }}>Nataru</option>
                                        </select>
                                        @error('nama_event')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Jurusan</label>
                                        <input class="form-control" name="jurusan" id="jurusan" type="text" placeholder="Masukkan Jurusan ..." value="{{ old('jurusan', $event->jurusan) }}" required>
                                        @error('jurusan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Jumlah Penumpang</label>
                                        <input class="form-control" name="jumlah_penumpang" id="jumlah_penumpang" type="number" placeholder="Masukkan Jumlah Penumpang ..." value="{{ old('jumlah_penumpang', $event->jumlah_penumpang) }}" required>
                                        @error('jumlah_penumpang')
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
