@extends('admin.layout.app')
@section('title','Masyarakat')
@section('content')
<div class="card">
    <div class="card-header">
      <h3 class="card-title">Daftar Masyarakat</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
      <table id="example1" class="table table-bordered table-striped">
        <thead>
        <tr>
          <th>NO</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Sebagai</th>
          <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
            @foreach ($user as $row )

            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $row->name }}</td>
              <td>{{ $row->email }}</td>
              <td>{{ $row->level }}</td>
                <td>
                    <form action="/">
                          <a href="/admin/edit_masyarakat/{{ $row->id }}" type="button" class="btn btn-default btn-sm" data-container="body" title="Edit">
                            <i class="fas fa-pen"></i>
                          </a>
                    </form>
                </td>

            </tr>
         @endforeach

        </tfoot>
      </table>
    </div>
    <!-- /.card-body -->
  </div>
@endsection
