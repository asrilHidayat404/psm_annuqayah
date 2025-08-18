<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaguCiptaan extends Model
{
    use HasFactory;
    protected $table = 'lagu_cipta';
    
    protected $fillable = [
        'judul_lagu', 'pencipta', 'deskripsi', 'file_audio', 'file_partitur', 'tahun_dibuat'
    ];
}
