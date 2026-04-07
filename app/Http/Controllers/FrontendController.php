<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Pengaduan;
use App\Models\Tanggapan;

class FrontendController extends Controller
{
    public function index()
    {
        $data['aduan']= Pengaduan::take(9)->orderBy('id_pengaduan','DESC')->get();
        return view('frontend.app',$data);
    }
  public function insert_aduan(Request $request)
  {
   $request->validate([
        'nama'=> 'required',
        'nik' => 'required',
        'alamat'=>'required',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'isi_laporan'=> 'required',
        'foto' => 'required|file|image|max:2048',
   ]);

    $file = $request->file('foto');
    $file_name = Str::random(25).'-'.$file->getClientOriginalName();
    $tujuan_upload = public_path('img');
    $file->move($tujuan_upload, $file_name);

   $data= [
    'nama'=> $request->nama,
    'nik'=> $request->nik,
    'alamat'=> $request->alamat,
    'latitude'=> $request->latitude,
    'longitude'=> $request->longitude,
    'isi_laporan'=>$request->isi_laporan,
    'foto'=>$file_name,
    'status' => 'proses',
    'tgl_pengaduan'=>now()
   ];
Pengaduan::insert($data);
return redirect()->back()->with('success','Terimakasih Aduan Telah Dikirim!!');
  }
  public function card($id_pengaduan)
  {
    $data['pengaduan']=Pengaduan::where('id_pengaduan',$id_pengaduan)->first();
    $data['tanggapan']=Tanggapan::join('users','users.id','=','tanggapans.id')->where('id_pengaduan',$id_pengaduan)->orderBy('id_tanggapan','DESC')->first();
    //nek siji ngo frist() nek banyak get()
    return view('frontend.card',$data);
  }
}
