<link rel="icon" type="image/x-icon" href="img/l__1_-removebg-preview.ico">
@extends('admin.layout.app')
@section('title','Aduan Masuk')
@section('content')
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Aduan yang masuk</h3>
            </div>
            <!-- /.card-header -->
            <div>
                <a href="print/" type="button" class="btn btn-default btn-sm mx-4" title="Print">
                    <i class="fas fa-print"></i> Print
                  </a>
            </div>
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
                  <th>Status</th>
                  <th colspan="3">Aksi</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($aduan as $row )
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->tgl_pengaduan }}</td>
                        <td>{{ $row->nik }}</td>
                        <td>{{ $row->nama }}</td>
                        <td>{{ Str::limit($row->isi_laporan,30) }}</td>
                        <td><img src="{{ asset('img').'/'.$row->foto }}" alt="" style="width: 80px;"></td>
                        <td>
                            <form action="/admin/status_aduan/{{ $row->id_pengaduan}}" class="action"method="POST">
                            @csrf
                                <small class="badge badge-{{ $row->status == 'proses'?'warning':'success' }}"><i class="fas fa-fw fa-{{ $row->status == 'proses'?'clock':'check' }}"></i> {{ $row->status }}</small>
                            </form>
                        </td>
                        <td>
                            <a href="/admin/delete_aduan/{{ $row->id_pengaduan }}" class="btn btn-danger btn-sm">Delete</a>

                            @if(Auth::user()->level == 'administrator')<a href="/card/{{ $row->id_pengaduan }}" class="btn btn-primary my-2 btn-sm">Print</a>
                            @endif

                            <a href="/admin/tanggapan/{{ $row->id_pengaduan }}" class="btn btn-secondary my-1 btn-sm">Tanggapi</a>
                        </td>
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
@endsection

