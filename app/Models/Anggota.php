<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    protected $table = 'anggota';
    protected $primaryKey = 'id';
     protected $fillable = [
        'user_id', 'nim', 'jurusan', 'angkatan', 'posisi_suara'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
