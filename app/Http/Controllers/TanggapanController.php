<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;

class TanggapanController extends Controller
{
    public function index($id_pengaduan)
    {
        $data['sidebar']='aduan';
        $data['pengaduan'] = Pengaduan::where('id_pengaduan',$id_pengaduan)->first();
        return view('admin.pages.tanggapan.tanggapan',$data);

    }
    public function tanggapi($id_pengaduan)
    {
        $data=[
            'id_pengaduan'=>$id_pengaduan,
            'tgl_tanggapan'=>now(),
            'tanggapan'=>request()->tanggapan,
            'id'=>auth()->user()->id,
        ];
        Tanggapan::insert($data);
        Pengaduan::where('id_pengaduan',$id_pengaduan)->update(['status'=>'selesai']);
        return redirect()->to('/admin/aduan_masuk')->with('success','Aduan Sudah Ditanggapi');
    }
}
