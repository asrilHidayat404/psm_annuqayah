<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\laguCiptaan;
use Illuminate\Support\Facades\Auth;

class UserlaguController extends Controller
{
    //
    public function index(){
        if (!Auth::check() || Auth::user()->role !== 'anggota') {
            abort(403, 'Anda tidak punya akses');
        }

        $lagu = laguCiptaan::orderBy('tahun_dibuat', 'desc')->get();

        return view('user.lagu_cipta.index', compact('lagu'));
    }
}
