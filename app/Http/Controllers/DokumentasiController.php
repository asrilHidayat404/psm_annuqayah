<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;    

class DokumentasiController extends Controller
{
    //
    public function index()
    {
        $kegiatans = Kegiatan::all(); 
        $dokumentasi = Dokumentasi::with('kegiatan')->get();
        return view('admin.dokumentasi.index', compact('dokumentasi','kegiatans'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'file_dokumen' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $filePath = $request->file('file_dokumen')->store('dokumen', 'public');

        Dokumentasi::create([
            'kegiatan_id' => $request->kegiatan_id,
            'file_dokumen' => $filePath,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);
        return response()->json($dokumentasi);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'file_dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $dokumentasi = Dokumentasi::findOrFail($id);
        $data = $request->only(['kegiatan_id', 'keterangan']);

        if ($request->hasFile('file_dokumen')) {
            // Simpan file baru dan hapus file lama
            if ($dokumentasi->file_dokumen) {
                \Storage::disk('public')->delete($dokumentasi->file_dokumen);
            }
            $data['file_dokumen'] = $request->file('file_dokumen')->store('dokumen', 'public');
        }

        $dokumentasi->update($data);

        return redirect()->back()->with('success', 'Dokumentasi berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);
        if ($dokumentasi->file_dokumen) {
            \Storage::disk('public')->delete($dokumentasi->file_dokumen);
        }
        $dokumentasi->delete();

        return redirect()->back()->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
