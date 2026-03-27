<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $data['sidebar'] = 'dashboard';
        $data['pengaduan']=Pengaduan::get();
        $data['user']=User::get();
        return view('admin.index',$data);
    }
}
