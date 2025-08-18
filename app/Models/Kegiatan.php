<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;
    protected $table = 'kegiatan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'lokasi',
        'jenis_kegiatan', 'deskripsi', 'created_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class);
    }
}
