<?php

// app/Http/Controllers/AnggotaUkmController.php
namespace App\Http\Controllers;

use App\Exports\AnggotaExport;
use App\Models\AnggotaUkm;
use App\Models\Mahasiswa;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;

class AnggotaUkmController extends Controller
{
    public function index(Request $request)
    {
        // Fitur Pencarian Data
        $query = AnggotaUkm::with(['mahasiswa', 'ukm']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('mahasiswa', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $anggota = $query->get();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        // Hanya tampilkan mahasiswa yang terdaftar resmi (is_resmi = 1) di dropdown
        $mahasiswas = Mahasiswa::where('terdaftar_resmi', true)->get();
        $ukms = Ukm::all();
        return view('anggota.create', compact('mahasiswas', 'ukms'));
    }

    public function store(Request $request)
    {
        // Validasi murni bawaan Laravel, tanpa AJAX
        $request->validate([
            'mahasiswa_id' => [
                'required',
                // Validasi harus terdaftar resmi di tabel mahasiswa
                Rule::exists('mahasiswas', 'id')->where('terdaftar_resmi', true),
                // Validasi unik agar 1 mhs = 1 ukm
                'unique:anggota_ukms,mahasiswa_id'
            ],
            'ukm_id' => 'required|exists:ukms,id',
            'tanggal_daftar' => 'required|date',
        ], [
            'mahasiswa_id.unique' => 'Mahasiswa ini sudah terdaftar di UKM lain!',
            'mahasiswa_id.exists' => 'Mahasiswa tidak valid atau belum terdaftar resmi!'
        ]);

        AnggotaUkm::create($request->all());

        return redirect()->route('anggota.index')->with('success', 'Pendaftaran anggota berhasil!');
    }



    public function edit($id)
    {
        $anggota = AnggotaUkm::findOrFail($id);
        // Tetap hanya tampilkan mahasiswa yang resmi di dropdown
        $mahasiswas = Mahasiswa::where('terdaftar_resmi', true)->get();
        $ukms = Ukm::all();

        return view('anggota.edit', compact('anggota', 'mahasiswas', 'ukms'));
    }

    public function update(Request $request, $id)
    {
        $anggota = AnggotaUkm::findOrFail($id);

        $request->validate([
            'mahasiswa_id' => [
                'required',
                Rule::exists('mahasiswas', 'id')->where('terdaftar_resmi', true),
                // Abaikan pengecekan unik untuk ID yang sedang diedit ini
                Rule::unique('anggota_ukms', 'mahasiswa_id')->ignore($anggota->id)
            ],
            'ukm_id' => 'required|exists:ukms,id',
            'tanggal_daftar' => 'required|date',
        ], [
            'mahasiswa_id.unique' => 'Mahasiswa ini sudah terdaftar di UKM lain!',
            'mahasiswa_id.exists' => 'Mahasiswa tidak valid atau belum terdaftar resmi!'
        ]);

        $anggota->update($request->all());

        return redirect()->route('anggota.index')->with('success', 'Data pendaftaran berhasil diupdate!');
    }

    public function destroy($id)
    {
        // Cari data anggota berdasarkan ID, lalu hapus
        $anggota = AnggotaUkm::findOrFail($id);
        $anggota->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('anggota.index')->with('success', 'Data pendaftaran berhasil dihapus!');
    }

    // Fungsi Cetak PDF
    public function cetakPdf()
    {
        $anggota = AnggotaUkm::with(['mahasiswa', 'ukm'])->get();
        $pdf = Pdf::loadView('anggota.pdf', compact('anggota'));
        return $pdf->download('Data-Anggota-UKM.pdf');
    }

    public function cetakExcel()
    {
        return Excel::download(new AnggotaExport, 'Data-Anggota-UKM.xlsx');
    }

}
