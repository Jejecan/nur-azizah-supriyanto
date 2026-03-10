<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lansia;
use App\Models\Pemeriksaan;
use Illuminate\Support\Facades\DB;

class PemeriksaanController extends Controller
{
    /**
     * Halaman utama pemeriksaan
     * Default: lansia pertama (jika ada)
     */
    public function index()
    {
        $lansias = Lansia::orderBy('nama')->get();

        $lansiaTerpilih = $lansias->count() > 0
            ? $lansias->first()
            : null;

        return view('pemeriksaan.index', [
            'lansias' => $lansias,
            'lansiaTerpilih' => $lansiaTerpilih,
        ]);
    }

    /**
     * Memilih lansia (klik tombol "Pilih")
     */
    public function pilih($id)
    {
        $lansias = Lansia::orderBy('nama')->get();

        $lansiaTerpilih = Lansia::where('id', (int) $id)->first();

        if (!$lansiaTerpilih && $lansias->count() > 0) {
            $lansiaTerpilih = $lansias->first();
        }

        return view('pemeriksaan.index', [
            'lansias' => $lansias,
            'lansiaTerpilih' => $lansiaTerpilih,
        ]);
    }

    /**
     * Simpan data pemeriksaan (ELOQUENT)
     */
    public function store(Request $request)
    {
        $request->validate([
            'lansia_id' => 'required|exists:lansia,id',
            'berat_badan' => 'required',
            'tinggi_badan' => 'required',
            'tekanan_darah' => 'required',
            'gula_darah' => 'required',
        ]);

        Pemeriksaan::create([
            'lansia_id' => $request->lansia_id,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'tekanan_darah' => $request->tekanan_darah,
            'gula_darah' => $request->gula_darah,
            'keluhan' => $request->keluhan,
            'saran' => $request->saran,
            'tanggal_periksa' => now(),
        ]);

        // UPDATE KUNJUNGAN TERAKHIR (ELOQUENT)
        Lansia::where('id', $request->lansia_id)->update([
            'kunjungan_terakhir' => now(),
        ]);

        return redirect()->back()->with('success', 'Data pemeriksaan berhasil disimpan');
    }

    /**
     * QUERY BUILDER — tampil data (bukti tugas)
     */
    public function indexQB()
    {
        $lansias = DB::table('lansia')
            ->select('id', 'nama', 'usia', 'gender', 'kunjungan_terakhir')
            ->orderBy('nama')
            ->get();

        return view('pemeriksaan.query_builder', compact('lansias'));
    }

    /**
     * 🔥 QUERY BUILDER — UPDATE KUNJUNGAN TERAKHIR
     * (FITUR KE-3 UNTUK TUGAS)
     */
    public function updateKunjunganQB($id)
    {
        DB::table('lansia')
            ->where('id', (int) $id)
            ->update([
                'kunjungan_terakhir' => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Kunjungan terakhir berhasil diperbarui (Query Builder)');
    }
}