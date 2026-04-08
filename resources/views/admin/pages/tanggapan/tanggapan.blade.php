@extends('admin.layout.app')
@section('title','Menanggapi Aduan')
@section('content')
<div class="page-card p-4">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="border rounded-4 p-4 h-100">
            <h2 class="section-title h3 mb-2">{{ $pengaduan->nama }}</h2>
            @if($pengaduan->judul_laporan)
                <div class="fw-semibold mb-2">{{ $pengaduan->judul_laporan }}</div>
            @endif
            <p class="text-muted mb-3">{{ $pengaduan->alamat }}</p>
            <div class="row g-3 mb-4">
                <div class="col-md-6"><small class="text-muted d-block">Kategori</small><span>{{ $pengaduan->kategori ?? '-' }}</span></div>
                <div class="col-md-6"><small class="text-muted d-block">Tanggal kejadian</small><span>{{ $pengaduan->tanggal_kejadian ? date('Y-m-d', strtotime($pengaduan->tanggal_kejadian)) : '-' }}</span></div>
                <div class="col-md-6"><small class="text-muted d-block">Wilayah</small><span>{{ $pengaduan->kelurahan ?? '-' }}, {{ $pengaduan->kecamatan ?? '-' }}, {{ $pengaduan->kabupaten_kota ?? '-' }}, {{ $pengaduan->provinsi ?? '-' }}</span></div>
                <div class="col-md-6"><small class="text-muted d-block">RT/RW</small><span>{{ $pengaduan->rt ?? '-' }}/{{ $pengaduan->rw ?? '-' }}</span></div>
                <div class="col-md-6"><small class="text-muted d-block">Email</small><span>{{ $pengaduan->email ?? '-' }}</span></div>
                <div class="col-md-6"><small class="text-muted d-block">No. HP</small><span>{{ $pengaduan->no_hp ?? '-' }}</span></div>
            </div>
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <img src="{{ asset('img').'/'.$pengaduan->foto }}" alt="" class="img-fluid rounded-4 border">
                </div>
                <div class="col-md-8">
                    <p>{{ $pengaduan->isi_laporan }}</p>
                    <small class="text-muted">Dikirim pada {{ date('l, Y-m-d',strtotime($pengaduan->tgl_pengaduan)) }}</small>
                </div>
            </div>
        </div>
        </div>
        <div class="col-lg-5">
            <div class="border rounded-4 p-4 h-100">
                <h3 class="h5 mb-3">Tulis Tanggapan</h3>
                <form action="/admin/tanggapi/{{ $pengaduan->id_pengaduan }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="tanggapan" class="form-label">Tanggapan</label>
                        <textarea class="form-control" placeholder="Beri tanggapan di sini" name="tanggapan" id="tanggapan" rows="8" required></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-3">Kirim Tanggapan</button>
                        <a href="/admin/aduan_masuk" class="btn btn-outline-secondary rounded-3">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
