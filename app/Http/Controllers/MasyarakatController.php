<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengaduan;

class MasyarakatController extends Controller

{
    public function index()
    {
        $data['sidebar']='masyarakat';
        $data['user'] = User::where('level', 'masyarakat')->get();
        $data['pengaduan'] = Pengaduan::get();
        return view('admin.pages.masyarakat', $data);
    }
    public function edit($id)
    {
        $data['sidebar']='masyarakat';
        $data['user'] = User::where('id', $id)->get();
        $data['id_user'] = $id;
        return view('admin.pages.edit.edit_masyarakat', $data);
    }
    public function update($id_user)
    {
        $data=[
            'level'=>request()->level
        ];
        User::where('id',$id_user)->update($data);
        return redirect()->to('/admin/masyarakat')->with('success','Level sudah dirubah');
    }
}
