@extends('admin.layout.app')
@section('title','Aduan Masuk')
@section('content')
<div class="page-card p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="section-title h3 mb-1">Aduan yang Masuk</h2>
            <p class="section-subtitle">Tabel Bootstrap sederhana untuk memantau laporan dan menindaklanjutinya.</p>
        </div>
        <a href="print/" class="btn btn-outline-primary rounded-3">
            <i class="bi bi-printer me-2"></i>Print
        </a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Tanggal</th>
              <th>Nik</th>
              <th>Nama</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Lokasi</th>
              <th>Wilayah</th>
              <th>Isi laporan</th>
              <th>Titik map</th>
              <th>Foto</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($aduan as $row )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->tgl_pengaduan }}</td>
                    <td>{{ $row->nik }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ Str::limit($row->judul_laporan, 35) }}</td>
                    <td><span class="badge rounded-pill badge-soft-primary">{{ $row->kategori ?? '-' }}</span></td>
                    <td>{{ Str::limit($row->alamat, 40) }}</td>
                    <td>{{ Str::limit(trim(($row->kelurahan ?? '-') . ', ' . ($row->kecamatan ?? '-') . ', ' . ($row->kabupaten_kota ?? '-')), 40) }}</td>
                    <td>{{ Str::limit($row->isi_laporan, 30) }}</td>
                    <td>
                        @if(!is_null($row->latitude) && !is_null($row->longitude))
                            <a href="https://www.openstreetmap.org/?mlat={{ $row->latitude }}&mlon={{ $row->longitude }}#map=17/{{ $row->latitude }}/{{ $row->longitude }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-info btn-sm rounded-3">
                                Lihat Titik
                            </a>
                        @else
                            <span class="badge text-bg-secondary">Belum ada</span>
                        @endif
                    </td>
                    <td>
                        <img src="{{ asset('img').'/'.$row->foto }}" alt="" class="rounded-3 border" style="width: 80px; height: 80px; object-fit: cover;">
                    </td>
                    <td>
                        <span class="badge rounded-pill {{ $row->status == 'proses' ? 'badge-soft-warning' : 'badge-soft-success' }}">
                            {{ $row->status }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="/admin/delete_aduan/{{ $row->id_pengaduan }}" class="btn btn-outline-danger btn-sm rounded-3">Delete</a>
                            @if(Auth::user()->level == 'administrator')
                                <a href="/card/{{ $row->id_pengaduan }}" class="btn btn-outline-primary btn-sm rounded-3">Detail</a>
                            @endif
                            <a href="/admin/tanggapan/{{ $row->id_pengaduan }}" class="btn btn-primary btn-sm rounded-3">Tanggapi</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
