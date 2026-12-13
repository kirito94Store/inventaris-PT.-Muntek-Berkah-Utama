<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResepTangki;
use App\Models\BahanBaku;

class ResepTangkiController extends Controller
{
    public function index()
    {
        $resepList = ResepTangki::with('bahanBaku')->get()->groupBy('jenis_tangki');
        $bahanBakus = BahanBaku::all();
        return view('resep.index', compact('resepList', 'bahanBakus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_tangki' => 'required|string',
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
        ]);

        ResepTangki::updateOrCreate(
            [
                'jenis_tangki' => $request->jenis_tangki,
                'bahan_baku_id' => $request->bahan_baku_id,
            ],
            [
                'jumlah_kebutuhan' => $request->jumlah_kebutuhan,
            ]
        );

        return redirect()->back()->with('success', 'Master Resep BOM berhasil disimpan/diperbarui!');
    }

    public function destroy($id)
    {
        $resep = ResepTangki::findOrFail($id);
        $resep->delete();

        return redirect()->back()->with('success', 'Komponen resep berhasil dihapus!');
    }
}