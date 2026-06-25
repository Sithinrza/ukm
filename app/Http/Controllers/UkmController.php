<?php

namespace App\Http\Controllers;

use App\Exports\UkmExport;
use App\Models\Mahasiswa;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Facades\Excel;

class UkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Ukm::query();

        if ($request->has('search')) {
            $query->where('nama_ukm', 'like', "%{$request->search}%");
        }

        $ukms = $query->get();
        return view('ukm.index', compact('ukms'));
    }

    public function create()
    {
        return view('ukm.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_ukm' => 'required|unique:ukms,nama_ukm']);
        Ukm::create($request->all());
        return redirect()->route('ukm.index')->with('success', 'UKM berhasil ditambah!');
    }

    public function edit($id)
    {
        $ukm = Ukm::findOrFail($id);
        return view('ukm.edit', compact('ukm'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_ukm' => 'required']);
        Ukm::findOrFail($id)->update($request->all());
        return redirect()->route('ukm.index')->with('success', 'UKM berhasil diupdate!');
    }

    public function destroy($id)
    {
        Ukm::findOrFail($id)->delete();
        return redirect()->route('ukm.index')->with('success', 'UKM dihapus!');
    }

    public function cetakPdf() {
        $ukms = Ukm::all();
        $pdf = Pdf::loadView('ukm.pdf', compact('ukms'));
        return $pdf->download('Data-UKM.pdf');
    }

    public function cetakExcel()
    {
        return Excel::download(new UkmExport, 'Data-UKM.xlsx');
    }
}
