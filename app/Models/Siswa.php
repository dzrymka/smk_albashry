<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [

        'user_id',
        'photo',
        'nis',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'agama',
        'nama_ayah',
        'nama_ibu',
        'nomor_kk',
        'nomor_akta',
        'asal_sekolah'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
