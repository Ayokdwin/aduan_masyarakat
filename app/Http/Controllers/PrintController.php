<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PrintController extends Controller
{
    public function index()
    {
        $data['aduan'] = Pengaduan::all();
        return view('admin.print',$data);
    }
}
