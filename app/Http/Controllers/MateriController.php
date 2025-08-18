<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;

class MateriController extends Controller
{
    //
    public function index()
    {
        $materi = Materi::all();
        return view('admin.materi.index', compact('materi'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:2048',
            'deskripsi' => 'nullable|string',
            // 'dibuat_oleh' => 'required|exists:users,id',
        ]);


        // Simpan file ke storage
        $filePath = $request->file('file_materi')->store('materi', 'public');
        Materi::create([
            'judul' => $request->judul,
            'tanggal' => $request->tanggal,
            'file_materi' => $filePath,
            'deskripsi' => $request->deskripsi,
            // 'dibuat_oleh' => $request->dibuat_oleh,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return response()->json($materi);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:2048',
            'deskripsi' => 'nullable|string',
            // 'dibuat_oleh' => 'required|exists:users,id',
        ]);

        $materi = Materi::findOrFail($id);
        $data = $request->only(['judul', 'tanggal', 'deskripsi']);
        
        if ($request->hasFile('file_materi')) {
            // Simpan file baru dan hapus file lama
            if ($materi->file_materi) {
                \Storage::disk('public')->delete($materi->file_materi);
            }
            $data['file_materi'] = $request->file('file_materi')->store('materi', 'public');
        }

        $materi->update($data);

        return redirect()->back()->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);
        if ($materi->file_materi) {
            \Storage::disk('public')->delete($materi->file_materi);
        }
        $materi->delete();

        return redirect()->back()->with('success', 'Materi berhasil dihapus.');
    }
}
