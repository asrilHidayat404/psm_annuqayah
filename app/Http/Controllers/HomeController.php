<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Struktur;
use App\Models\Kegiatan;
use App\Models\Devisi;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
         $this->middleware('auth')->except(['index']);
    }

    /**
     * Show the application dashboard, redirected by role.
     */

    public function index()
{
    $user = auth()->user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.home');
    }

    // Ambil struktur + relasi devisi
    // $struktur = Struktur::with('devisi')->get();

    // $ketua = Struktur::whereHas('devisi', function ($query) {
    //     $query->where('nama_devisi', 'Ketua');
    // })->first();

    // $anggota = Struktur::whereHas('devisi', function ($query) {
    //     $query->where('nama_devisi', '!=', 'Ketua');
    // })->get();

    $kegiatan = Kegiatan::with('dokumentasi')->latest()->take(6)->get();

    return view('user.home', compact('kegiatan'));
}

}
