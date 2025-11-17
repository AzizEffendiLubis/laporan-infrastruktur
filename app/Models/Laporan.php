<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id', 'judul', 'deskripsi', 'kategori', 'lokasi',
        'rt', 'rw', 'kelurahan', 'tingkat_urgensi', 'foto',
        'status', 'catatan_rt', 'catatan_kelurahan',
        'tanggal_diteruskan', 'tanggal_selesai'
    ];

    protected $casts = [
        'foto' => 'array',
        'tanggal_diteruskan' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function komentars()
    {
        return $this->hasMany(KomentarLaporan::class);
    }
}
