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
        <h1>Data Event Tahunan</h1>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/kelolaevent">Data Event Tahunan</a></li>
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
              <a href="{{ route('cetak-event') }}" class="btn btn-info">Cetak PDF</a>
              <a href="/kelolaevent/create" class="btn btn-success">+ Tambah</a>
            </div>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
              <table id="eventTahunan" class="table align-items-center mt-4 mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">No</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Nama Event tahunan</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Jurusan</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Jumlah Penumpang</th>
                    <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($event as $row)
                    <tr>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $loop->iteration }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->nama_event }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->jurusan }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        {{ $row->jumlah_penumpang }}
                      </td>
                      <td class="text-xs font-weight-bolder" style="text-align: center;">
                        <form id="delete-form-{{ $row->id }}" action="{{ route('kelolaevent.destroy', $row->id) }}" method="POST">
                          <a href="{{ route('kelolaevent.edit', $row->id) }}" class="btn btn-sm mb-0 me-1 btn-warning">Edit</a>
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
        $('#eventTahunan').DataTable();
    });
</script>
</main>

