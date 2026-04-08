<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Carbon\Carbon;

class FrontendController extends Controller
{
    public function index()
    {
        $data['aduan']= Pengaduan::take(9)->orderBy('id_pengaduan','DESC')->get();

        $completedDurations = Tanggapan::join('pengaduans', 'pengaduans.id_pengaduan', '=', 'tanggapans.id_pengaduan')
            ->select('pengaduans.tgl_pengaduan', 'tanggapans.tgl_tanggapan')
            ->get()
            ->map(function ($item) {
                return Carbon::parse($item->tgl_pengaduan)->diffInDays(Carbon::parse($item->tgl_tanggapan));
            });

        $averageProcessingDays = $completedDurations->count() > 0
            ? round($completedDurations->avg(), 1)
            : null;

        $data['average_processing_time'] = is_null($averageProcessingDays)
            ? 'Belum ada data'
            : rtrim(rtrim(number_format($averageProcessingDays, 1, '.', ''), '0'), '.') . ' hari';

        return view('frontend.app',$data);
    }
  public function insert_aduan(Request $request)
  {
   $request->validate([
        'nama'=> 'required|string|max:100',
        'nik' => 'required|digits_between:16,20',
        'email' => 'required|email|max:100',
        'no_hp' => 'required|string|min:10|max:20',
        'judul_laporan' => 'required|string|max:150',
        'alamat'=>'required|string|max:255',
        'provinsi' => 'required|string|max:100',
        'kabupaten_kota' => 'required|string|max:100',
        'kecamatan' => 'required|string|max:100',
        'kelurahan' => 'required|string|max:100',
        'rt' => 'required|digits_between:1,3',
        'rw' => 'required|digits_between:1,3',
        'kategori' => 'required|string|max:100',
        'tanggal_kejadian' => 'required|date|before_or_equal:today',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'isi_laporan'=> 'required|string|min:20',
        'foto' => 'required|file|image|max:2048',
   ]);

    $file = $request->file('foto');
    $file_name = Str::random(25).'-'.$file->getClientOriginalName();
    $tujuan_upload = public_path('img');
    $file->move($tujuan_upload, $file_name);

   $data= [
    'nama'=> trim($request->nama),
    'nik'=> preg_replace('/\D+/', '', $request->nik),
    'email'=> trim($request->email),
    'no_hp'=> preg_replace('/[^\d+]/', '', $request->no_hp),
    'judul_laporan'=> trim($request->judul_laporan),
    'alamat'=> trim($request->alamat),
    'provinsi'=> trim($request->provinsi),
    'kabupaten_kota'=> trim($request->kabupaten_kota),
    'kecamatan'=> trim($request->kecamatan),
    'kelurahan'=> trim($request->kelurahan),
    'rt'=> str_pad(preg_replace('/\D+/', '', $request->rt), 3, '0', STR_PAD_LEFT),
    'rw'=> str_pad(preg_replace('/\D+/', '', $request->rw), 3, '0', STR_PAD_LEFT),
    'kategori'=> trim($request->kategori),
    'tanggal_kejadian'=> $request->tanggal_kejadian,
    'latitude'=> $request->latitude,
    'longitude'=> $request->longitude,
    'isi_laporan'=> trim($request->isi_laporan),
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
