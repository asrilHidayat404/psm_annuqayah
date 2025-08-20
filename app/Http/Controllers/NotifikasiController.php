<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use App\Models\User;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Http;

class NotifikasiController extends Controller
{
    protected $wa;

    public function __construct(WhatsappService $wa)
    {
        $this->wa = $wa;
    }

    public function index()
    {
        $users = User::all();

        $response = Http::get(env('WA_GATEWAY_URL') . '/get-qr');

        $qr = null;
        if ($response->successful() && $response['status']) {
            $qr = $response['qr']; // ambil base64 QR
        }

        return view('admin.notifikasi.index', compact('users', 'qr'));
    }


    public function kirim(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi_pesan' => 'required',
            'jenis' => 'required',
            'via' => 'required',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $user = $request->filled('user_id')
            ? User::where('id', $request->user_id)->first()
            : User::all();

        // dd($request);

        if ($request->via === 'whatsapp') {
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => $request->judul,
                'isi_pesan' => $request->isi_pesan,
                'jenis' => $request->jenis,
                'via' => $request->via,
                'dikirim_pada' => now(),
            ]);

            try {
                $this->wa->kirimPesan($user->no_whatsapp, $request->isi_pesan);
            } catch (\Exception $e) {
                dd($e);
            }
        }

        // foreach ($users as $user) {
        //     // Buat notifikasi
        //     Notifikasi::create([
        //         'user_id' => $user->id,
        //         'judul' => $request->judul,
        //         'isi_pesan' => $request->isi_pesan,
        //         'jenis' => $request->jenis,
        //         'via' => $request->via,
        //         'dikirim_pada' => now(),
        //     ]);

        //     // Kirim via WhatsApp jika dipilih

        // }

        return back()->with('success', 'Notifikasi berhasil dikirim.');
    }
}
