<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'tgl_pengaduan',
        'nik',
        'nama',
        'judul_laporan',
        'email',
        'no_hp',
        'alamat',
        'provinsi',
        'kabupaten_kota',
        'kecamatan',
        'kelurahan',
        'rt',
        'rw',
        'kategori',
        'tanggal_kejadian',
        'latitude',
        'longitude',
        'isi_laporan',
        'foto',
        'status',
    ];

    protected $casts = [
        'tgl_pengaduan' => 'date',
        'tanggal_kejadian' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];
}
