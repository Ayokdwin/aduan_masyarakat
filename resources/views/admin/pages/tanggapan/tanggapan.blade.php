@extends('admin.layout.app')
@section('title','Menanggapi Aduan')
@section('content')
<style>
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    textarea:-webkit-autofill,
    textarea:-webkit-sutofill:hover,
    textarea:-webkit-sutofill:focus,
    select:-webkit-autofill,
    select:-webkit-autofill:hover,
    select:-webkit-autofill:focus{
        -webkit-text-fill-color: black;
        -webkit-box-shadow:0 0 0 30px black inset !important;
    }

</style>

<section class="content mt-5">
    <div class="card ">
        <div class="card-header">
            <h3>{{ $pengaduan->nama }}</h3>
            <small>{{ $pengaduan->alamat }}</small>
            <div class="row">
                <div class="col-4">
                    <img src="{{ asset('img').'/'.$pengaduan->foto }}" alt="" style="width: 200px;">
                </div>
                <div class="col-7">
                    <p>{{ $pengaduan->isi_laporan }}</p>
                    <small class="float-right">- {{ date('l, Y-m-d',strtotime($pengaduan->tgl_pengaduan)) }} -</small>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="container-fluid ">
                <form action="/admin/tanggapi/{{ $pengaduan->id_pengaduan }}"  method="post">
                    @csrf
                    <div class="form-floating my-3">
                        <label for="floatingTextarea">Tanggapan</label>
                        <textarea class="form-control" placeholder="Beri Tanggapan Disini" name="tanggapan" id="tanggapan" required></textarea>
                      </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
