<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama_lengkap',
        'username',
        'email_akademik',
        'program_studi',
        'kelas',
        'wali_mahasiswa',
        'jalur_usm',
        'tanggal_masuk',
        'angkatan',
        'status_akhir',
        'foto'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];
}