<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaguCiptaan;

class Lagu_ciptaController extends Controller
{
    //
    public function index()
    {
        $laguCiptaan = LaguCiptaan::all();
        return view('admin.lagu_cipta.index', compact('laguCiptaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_lagu' => 'required|string|max:255',
            'pencipta' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_audio' => 'required|file|mimes:mp3,wav|max:2048',
            'tahun_dibuat' => 'required|date_format:Y',
        ]);

        // Simpan file audio ke storage
        $audioPath = $request->file('file_audio')->store('lagu_cipta/audio', 'public');
        $partiturPath = $request->hasFile('file_partitur') ? $request->file('file_partitur')->store('lagu_cipta/partitur', 'public') : null;

        LaguCiptaan::create([
            'judul_lagu' => $request->judul_lagu,
            'pencipta' => $request->pencipta,
            'deskripsi' => $request->deskripsi,
            'file_audio' => $audioPath,
            'tahun_dibuat' => $request->tahun_dibuat,
        ]);

        return redirect()->back()->with('success', 'Lagu ciptaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $laguCiptaan = LaguCiptaan::findOrFail($id);
        return response()->json($laguCiptaan);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_lagu' => 'required|string|max:255',
            'pencipta' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_audio' => 'nullable|file|mimes:mp3,wav|max:2048',
            'tahun_dibuat' => 'required|date_format:Y',
        ]);

        $laguCiptaan = LaguCiptaan::findOrFail($id);
        $data = $request->only(['judul_lagu', 'pencipta', 'deskripsi', 'tahun_dibuat']);

        if ($request->hasFile('file_audio')) {
            // Simpan file audio baru dan hapus file lama
            if ($laguCiptaan->file_audio) {
                \Storage::disk('public')->delete($laguCiptaan->file_audio);
            }
            $data['file_audio'] = $request->file('file_audio')->store('lagu_cipta/audio', 'public');
        }

        $laguCiptaan->update($data);

        return redirect()->back()->with('success', 'Lagu ciptaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laguCiptaan = LaguCiptaan::findOrFail($id);
        if ($laguCiptaan->file_audio) {
            \Storage::disk('public')->delete($laguCiptaan->file_audio);
        }
        
        $laguCiptaan->delete();

        return redirect()->back()->with('delete', 'Lagu ciptaan berhasil dihapus.');
    }
}
