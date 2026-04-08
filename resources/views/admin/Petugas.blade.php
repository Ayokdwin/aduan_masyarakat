@extends('admin.layout.app')
@section('title','Petugas')
@section('content')
<div class="page-card p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="section-title h3 mb-1">Daftar Petugas</h2>
            <p class="section-subtitle">Kelola akun petugas yang memproses dan menanggapi aduan.</p>
        </div>
        <span class="badge rounded-pill badge-soft-warning px-3 py-2">{{ $user->count() }} akun</span>
    </div>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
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
              <td><span class="badge rounded-pill badge-soft-warning">{{ $row->level }}</span></td>
                <td>
                    <a href="/admin/edit_petugas/{{ $row->id }}" class="btn btn-outline-primary btn-sm rounded-3">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                </td>
            </tr>
         @endforeach
        </tbody>
      </table>
    </div>
</div>
@endsection
