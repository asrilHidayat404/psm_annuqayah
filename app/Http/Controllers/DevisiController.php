<?php

namespace App\Http\Controllers;

use App\Models\Devisi;
use Illuminate\Http\Request;

class DevisiController extends Controller
{
    public function index()
    {
        $devisi = Devisi::all();
        return view('admin.devisi.index', compact('devisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_devisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'priode' => 'required|string|max:20',
        ]);

        Devisi::create([
            'nama_devisi' => $request->nama_devisi,
            'deskripsi' => $request->deskripsi,
            'priode' => $request->priode,
        ]);

        return redirect()->back()->with('success', 'Devisi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $devisi = Devisi::findOrFail($id);
        return response()->json($devisi);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_devisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'priode' => 'required|string|max:50',
        ]);

        $devisi = Devisi::findOrFail($id);
        $devisi->update($request->only(['nama_devisi', 'deskripsi', 'priode']));

        return redirect()->back()->with('success', 'Devisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $devisi = Devisi::findOrFail($id);
        $devisi->delete();

        return redirect()->back()->with('delete', 'Devisi berhasil dihapus.');
    }
}
