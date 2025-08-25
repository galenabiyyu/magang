<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'photo_path', 'bidang',
    ];

    // daftar bidang untuk dropdown (pakai satu sumber kebenaran)
    public const BIDANG = [
        'Teknologi Informasi dan Komunikasi',
        'Aplikasi dan Informatika',
        'Statistik',
        'Sekretariat',
        'Informasi dan Komunikasi Publik',
        'Penjabat Pengelola Informasi dan Dokumentasi',
    ];

    // relasi ke peserta magang
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}
