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
                        <form class="forms-sample" method="post" action="{{ route('databus.update', $bus->id) }}" enctype="multipart/form-data">
                            @method('put')
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nama Bus</label>
                                        <input class="form-control" name="nama_bus" id="nama_bus" type="text" placeholder="Masukkan Nama Bus ..." value="{{ old('nama_bus', $bus->nama_bus ) }}" required autofocus>
                                        @error('nama_bus')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Kelas</label>
                                        <input class="form-control" name="kelas" id="kelas" type="text" placeholder="Masukkan Kelas ..." value="{{ old('kelas', $bus->kelas) }}" required>
                                        @error('kelas')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Jurusan</label>
                                        <input class="form-control" name="jurusan" id="jurusan" type="text" placeholder="Masukkan Jurusan ..." value="{{ old('jurusan', $bus->jurusan) }}" required>
                                        @error('jurusan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Foto</label>
                                        <input class="form-control" name="foto" id="foto" type="file" accept="img/*" 
                                               onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])">
                                        
                                        @if(old('foto', $bus->foto)) <!-- Periksa apakah ada data yang sudah ada sebelumnya -->
                                            <div class="mt-1">
                                                <img src="{{ asset('img/'.old('foto', $bus->foto)) }}" alt="Foto" 
                                                     width="100px" style="border-radius: 10px; border: 2px solid #106EEA;">
                                                <small style="color:#106EEA; font-size: 11px;"><b>(Foto Terbaru)</b></small>
                                            </div>
                                        @else
                                            <div class="mt-1">
                                                <img src="" id="output" width="100px" style="border-radius: 10px; border: 2px solid #106EEA;">
                                                <small style="color:#106EEA; font-size: 11px;"><b>(Foto Terbaru)</b></small>
                                            </div>
                                        @endif
                                        
                                        @error('foto')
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
