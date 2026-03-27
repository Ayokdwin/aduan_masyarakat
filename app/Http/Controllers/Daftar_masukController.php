<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class Daftar_masukController extends Controller
{
    public function card()
    {
        $data['pengaduan'] = Pengaduan::all();
        return view('frontend.daftar_aduan',$data);
    }
}

