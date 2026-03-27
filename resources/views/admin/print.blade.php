<link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
<link rel="icon" type="image/x-icon" href="img/l__1_-removebg-preview.ico">
<title>Print</title>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Laporan aduan yang masuk</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="myTable" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Nik</th>
                  <th>Nama</th>
                  <th>Isi laporan</th>
                  <th>Foto</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($aduan as $row )
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->tgl_pengaduan }}</td>
                        <td>{{ $row->nik }}</td>
                        <td>{{ $row->nama }}</td>
                        <td>{{ $row->isi_laporan }}</td>
                        <td><img src="{{ asset('img').'/'.$row->foto }}" alt="" style="width: 80px;"></td>
                    </tr>
                    @endforeach

                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
<script>
    window.print();
</script>
