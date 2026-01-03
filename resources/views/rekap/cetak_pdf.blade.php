<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        table {
        border-collapse: collapse;
        width: 100%;
        }

        th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
        }
        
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Rekap PDF</title>
</head>
<body>
  <h2 style="text-align: center">DATA REKAP BUS TAHUN INI</h2>
    <table id="rekap" class="table align-items-center mt-4 mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">No</th>
            <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Nama Bus</th>
            <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Bulan</th>
            <th class="text-uppercase text-xs font-weight-bolder" style="text-align: center;">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rekap as $row)
            <tr>
              <td class="text-xs font-weight-bolder" style="text-align: center;">
                {{ $loop->iteration }}
              </td>
              <td class="text-xs font-weight-bolder" style="text-align: center;">
                {{ $row->nama_bus }}
              </td>
              <td class="text-xs font-weight-bolder" style="text-align: center;">
                {{ $row->bulan }}
              </td>
              <td class="text-xs font-weight-bolder" style="text-align: center;">
                {{ $row->jumlah }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
</body>
</html>