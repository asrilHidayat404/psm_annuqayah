<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    //
    public function index(){
        if (!Auth::check() || Auth::user()->role !== 'anggota') {
            abort(403, 'Anda tidak punya akses');
        }

        // ambil semua kegiatan terbaru
        $kegiatan = Kegiatan::orderBy('tanggal_mulai', 'asc')->get();

        return view('user.jadwal.index', compact('kegiatan'));
    }

    
}
