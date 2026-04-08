@extends('admin.layout.app')
@section('title','Edit Petugas')
@section('content')
@php $selectedUser = $user->first(); @endphp
<div class="page-card p-4">
    <div class="mb-4">
        <h2 class="section-title h3 mb-1">Ubah Level Petugas</h2>
        <p class="section-subtitle">Kelola perpindahan akun petugas ke administrator atau masyarakat dengan form Bootstrap sederhana.</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="border rounded-4 p-3 h-100">
                <div class="text-muted small mb-2">Nama pengguna</div>
                <div class="fw-semibold">{{ $selectedUser->name }}</div>
                <div class="text-muted small mt-3 mb-2">Email</div>
                <div>{{ $selectedUser->email }}</div>
                <div class="text-muted small mt-3 mb-2">Level saat ini</div>
                <span class="badge rounded-pill badge-soft-warning">{{ $selectedUser->level }}</span>
            </div>
        </div>
        <div class="col-lg-7">
            <form action="/admin/update_petugas/{{ $id_user }}" method="post" class="border rounded-4 p-3">
                @csrf
                <div class="mb-3">
                    <label for="level" class="form-label">Ubah Level</label>
                    <select name="level" id="level" class="form-select">
                        <option value="administrator">Administrator</option>
                        <option value="masyarakat">Masyarakat</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-3">Simpan Perubahan</button>
                    <a href="/admin/petugas" class="btn btn-outline-secondary rounded-3">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
