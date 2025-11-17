<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan daftar laporan sesuai role user
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isWarga()) {
            // Hanya laporan milik warga itu sendiri
            $laporans = Laporan::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        } elseif ($user->isRT()) {
            // Semua laporan dalam wilayah RT 038/000
            $laporans = Laporan::where('rt', '038')
                ->where('rw', '000')
                ->where('kelurahan', 'Simpang Rimbo')
                ->latest()
                ->paginate(10);
        } else {
            // Kelurahan melihat laporan yang sudah diteruskan/dikerjakan/selesai
            $laporans = Laporan::where('kelurahan', 'Simpang Rimbo')
                ->whereIn('status', ['diteruskan_kelurahan', 'sedang_dikerjakan', 'selesai'])
                ->latest()
                ->paginate(10);
        }

        return view('laporan.index', compact('laporans'));
    }

    /**
     * Simpan laporan baru
     */
        public function create()
    {
        return view('laporan.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'tingkat_urgensi' => 'required|in:rendah,sedang,tinggi,darurat',
            'foto.*' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $fotos = [];

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('laporan-foto', 'public');
                $fotos[] = $path;
            }
        }

        Laporan::create([
            'user_id' => $user->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'lokasi' => $validated['lokasi'],
            'rt' => '038',
            'rw' => '000',
            'kelurahan' => 'Simpang Rimbo',
            'tingkat_urgensi' => $validated['tingkat_urgensi'],
            'foto' => $fotos,
            'status' => 'pending',
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Menampilkan detail laporan
     */
    public function show($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('laporan.show', compact('laporan'));
    }
    public function updateStatus(Request $request, $id)
{
    $laporan = Laporan::findOrFail($id);

    // Validasi status baru & catatan
    $validated = $request->validate([
        'status' => 'required|string',
        'catatan_rt' => 'nullable|string',
        'catatan_kelurahan' => 'nullable|string',
    ]);

    // Update status & catatan sesuai role
    $laporan->status = $validated['status'];

    if (auth()->user()->isRT()) {
        $laporan->catatan_rt = $validated['catatan_rt'] ?? null;
        if ($validated['status'] === 'diteruskan_kelurahan') {
            $laporan->tanggal_diteruskan = now();
        }
    } elseif (auth()->user()->isKelurahan()) {
        $laporan->catatan_kelurahan = $validated['catatan_kelurahan'] ?? null;
        if ($validated['status'] === 'selesai') {
            $laporan->tanggal_selesai = now();
        }
    }

    $laporan->save();

    return redirect()
        ->route('laporan.show', $laporan->id)
        ->with('success', 'Status laporan berhasil diperbarui.');
}

}
