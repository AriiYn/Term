@include('officer.header')
@include('officer.navbar')
@include('officer.sidebar')
@include('officer.footer')

<style>
      .table-striped tbody tr:hover {
        background-color: #ddd;
    }

    .btn:hover {
        background-color: #e57373; /* Ganti dengan warna yang Anda inginkan */
    }

    .table th, .table td {
        padding: 8px; /* Ganti dengan ukuran padding yang Anda inginkan */
    }
</style>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Daftar Bus</h1>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/databus">Data Bus</a></li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

  <div class="container-fluid py-4" style="border-radius: 100px">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          @if(session()->has('message'))
            <div class="mt-4 ms-3 me-3 text-light fw-bold alert alert-success" role="alert">
                {{ session('message') }}
            </div>
          @endif
          @if(session()->has('delete'))
            <div class="mt-4 ms-3 me-3 text-light fw-bold alert alert-danger" role="alert">
                {{ session('delete') }}
            </div>
          @endif
          <div class="card-header pb-0 d-flex justify-content-end">
            <div>
              <a href="{{ route('cetak-bus') }}" class="btn btn-info">Cetak PDF</a>
              <a href="/databus/create" class="btn btn-success">+ Tambah</a>
            </div>
          </div>
          {{-- <form class="d-flex" role="search" action="/databus" method="GET">
            <input class="form-control me-2" type="search" name="search" placeholder="Cari Nama Bus" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form> --}}
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table id="bus" class="table align-items-center mt-4 mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">No</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Nama Bus</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Kelas</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Jurusan</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">foto</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($bus as $row)
                    <tr>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $loop->iteration }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->nama_bus }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->kelas }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->jurusan }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <img src="{{ asset('img/'.$row->foto) }}" width="100px" style="border-radius: 10px;">
                      </td>
                      {{-- <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <a href="{{ asset('img/'.$row->foto) }}" target="_blank" data-toggle="modal" data-target="#imageModal">
                            <img src="{{ asset('img/'.$row->foto) }}" width="100px" style="border-radius: 10px;">
                        </a>
                      </td> --}}
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <form id="delete-form-{{ $row->id }}" action="{{ route('databus.destroy', $row->id) }}" method="POST">
                          <a href="{{ route('databus.edit', $row->id) }}" class="btn btn-sm mb-0 me-1 btn-warning">Edit</a>
                          @csrf
                          @method('DELETE')
                          <button onclick="return confirm('Apakah Anda yakin?')" class="btn btn-sm mb-0 me-1 btn-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
        $('#bus').DataTable();
    });
</script>
</main>

