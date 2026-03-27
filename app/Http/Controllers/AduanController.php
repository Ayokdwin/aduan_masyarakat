<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AduanController extends Controller
{
    public function index()
    {
        $data['sidebar']='aduan';
        $data['aduan']= Pengaduan::all();
        return view('admin.pages.aduan.aduan_masuk',$data);
    }
    public function delete_aduan($id_pengaduan)
    {
        
        Pengaduan::where('id_pengaduan',$id_pengaduan)->delete();
        return redirect()->back()->with('danger','Aduan Sudah Dihapus');
    }
    public function status($id_pengaduan)
    {
        $status="";
        if(request()->status == 'proses'){
            $status= "selesai";
        }elseif(request()->status == 'selesai'){
            $status="proses";
        }

        Pengaduan::where('id_pengaduan',$id_pengaduan)->update(['status'=>$status]);

        return redirect()->back();

    }
}
