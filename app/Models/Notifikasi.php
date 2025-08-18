<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;
    protected $table = 'notifikasi';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id', 'judul', 'isi_pesan', 'jenis', 'via', 'dikirim_pada', 'status_baca'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
