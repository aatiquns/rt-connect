<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'nik',
    'no_kk',
    'nama_lengkap',
    'alamat',
    'no_telp',
    'status_tinggal',
    'status_verifikasi'
])]
class Warga extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
