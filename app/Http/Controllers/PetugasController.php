<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PetugasController extends Controller
{
    public function index()
    {
        $data['sidebar']='petugas';
        $data['user']=User::where('level','petugas')->get();
        return view('admin.Petugas',$data);
    }
    public function edit($id)
    {
        $data['sidebar']='petugas';
        $data['user']=User::where('id',$id)->get();
        $data['id_user']=$id;
        return view('admin.pages.edit.edit_petugas',$data);
    }
    public function update($id_user)
    {
        $data=[
            'level'=>request()->level
        ];
        User::where('id',$id_user)->update($data);
        return redirect()->to('/admin/petugas')->with('success','Level sudah dirubah');
    }
}
