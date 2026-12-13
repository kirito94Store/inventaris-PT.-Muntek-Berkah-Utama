<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBaku;
use App\Models\BarangMasuk;
use App\Models\TangkiJadi;
use App\Models\Persetujuan;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $bahanBakus = BahanBaku::all()->sortBy('nama_barang');

        // Validasi filter pencarian
        foreach (['masuk', 'tangki'] as $prefix) {
            $request->validate([
                $prefix . '_q' => 'nullable|string|max:255',
                $prefix . '_period' => 'nullable|in:all,today,week,monthnow,yearnow,custom',
                $prefix . '_hari' => 'nullable|date_format:Y-m-d',
                $prefix . '_bulan' => 'nullable|integer|min:1|max:12',
                $prefix . '_tahun' => 'nullable|integer|min:1900|max:2100',
                $prefix . '_limit' => 'nullable|in:10,25,50,100',
            ]);
        }

        // RIWAYAT BARANG MASUK
        $queryMasuk = BarangMasuk::with('bahanBaku');

        if ($request->filled('masuk_q')) {
            $keyword = trim($request->masuk_q);

            $queryMasuk->where(function ($query) use ($keyword) {
                $query->where('supplier', 'like', "%{$keyword}%")
                    ->orWhereHas('bahanBaku', function ($bahan) use ($keyword) {
                        $bahan->where('nama_barang', 'like', "%{$keyword}%")
                            ->orWhere('kode_barang', 'like', "%{$keyword}%");
                    });
            });
        }

        $this->filterPeriode(
            $queryMasuk,
            $request,
            'masuk',
            'tanggal'
        );

        $barangMasuks = $queryMasuk
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(
                (int) ($request->input('masuk_limit') ?: 10),
                ['*'],
                'page_masuk'
            )
            ->withQueryString()
            ->appends(['tab' => 'riwayat-masuk']);

        // RIWAYAT TANGKI JADI
        $queryTangki = TangkiJadi::query();

        if ($request->filled('tangki_q')) {
            $keyword = trim($request->tangki_q);

            $queryTangki->where(function ($query) use ($keyword) {
                $query->where('nama_tangki', 'like', "%{$keyword}%")
                    ->orWhere('no_serial_or_po', 'like', "%{$keyword}%");
            });
        }

        $this->filterPeriode(
            $queryTangki,
            $request,
            'tangki',
            'tanggal_selesai'
        );

        $tangkiJadis = $queryTangki
            ->orderByDesc('tanggal_selesai')
            ->orderByDesc('id')
            ->paginate(
                (int) ($request->input('tangki_limit') ?: 10),
                ['*'],
                'page_tangki'
            )
            ->withQueryString()
            ->appends(['tab' => 'riwayat']);

        return view('inventaris.index', compact(
            'bahanBakus',
            'barangMasuks',
            'tangkiJadis'
        ));
    }

    // Filter periode riwayat
    private function filterPeriode($query, Request $request, $prefix, $column)
    {
        $periode = $request->input($prefix . '_period');

        if (!$periode) {
            $periode = (
                $request->filled($prefix . '_hari') ||
                $request->filled($prefix . '_bulan') ||
                $request->filled($prefix . '_tahun')
            ) ? 'custom' : 'all';
        }

        $today = now('Asia/Jakarta');

        switch ($periode) {
            case 'today':
                $query->whereDate(
                    $column,
                    $today->toDateString()
                );
                break;

            case 'week':
                $query->whereDate(
                    $column,
                    '>=',
                    $today->copy()->subDays(6)->toDateString()
                )->whereDate(
                    $column,
                    '<=',
                    $today->toDateString()
                );
                break;

            case 'monthnow':
                $query->whereMonth($column, $today->month)
                    ->whereYear($column, $today->year);
                break;

            case 'yearnow':
                $query->whereYear($column, $today->year);
                break;

            case 'custom':
                if ($request->filled($prefix . '_hari')) {
                    $query->whereDate(
                        $column,
                        $request->input($prefix . '_hari')
                    );
                } else {
                    if ($request->filled($prefix . '_bulan')) {
                        $query->whereMonth(
                            $column,
                            $request->input($prefix . '_bulan')
                        );
                    }

                    if ($request->filled($prefix . '_tahun')) {
                        $query->whereYear(
                            $column,
                            $request->input($prefix . '_tahun')
                        );
                    }
                }
                break;

            default:
                break;
        }

        return $query;
    }

    public function storeBahan(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|unique:bahan_bakus,kode_barang',
            'nama_barang' => 'required|string',
            'satuan' => 'required|string',
        ]);

        BahanBaku::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
        ]);

        return redirect()->back()->with(
            'success',
            'Master bahan baku berhasil ditambahkan!'
        );
    }

    public function storeMasuk(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'jumlah' => 'required|numeric|min:0.01',
            'supplier' => 'required|string',
        ]);

        BarangMasuk::create($request->all());

        return redirect()->back()->with(
            'success',
            'Barang masuk berhasil dicatat dan stok bertambah!'
        );
    }

    public function updateMasuk(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bahan_baku_id' => 'required|exists:bahan_bakus,id',
            'jumlah' => 'required|numeric|min:0.01',
            'supplier' => 'required|string',
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);
        $barangMasuk->update($request->all());

        Persetujuan::where('tipe_aksi', 'edit_masuk')
            ->where('target_id', $id)
            ->delete();

        return redirect()->back()->with(
            'success',
            'Data barang masuk berhasil diperbarui! Status izin edit telah di-reset.'
        );
    }

    public function destroyMasuk($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barangMasuk->delete();

        return redirect()->back()->with(
            'success',
            'Data barang masuk berhasil dihapus!'
        );
    }

    public function storeTangki(Request $request)
    {
        $request->validate([
            'tanggal_selesai' => 'required|date',
            'nama_tangki' => 'required|string',
            'jumlah_unit' => 'required|integer|min:1',
            'no_serial_or_po' => 'required|string',
        ]);

        TangkiJadi::create($request->all());

        return redirect()->back()->with(
            'success',
            'Tangki selesai dicatat dan stok bahan otomatis terpotong sesuai BOM!'
        );
    }

    public function updateTangki(Request $request, $id)
    {
        $request->validate([
            'tanggal_selesai' => 'required|date',
            'nama_tangki' => 'required|string',
            'jumlah_unit' => 'required|integer|min:1',
            'no_serial_or_po' => 'required|string',
        ]);

        $tangkiJadi = TangkiJadi::findOrFail($id);
        $tangkiJadi->update($request->all());

        Persetujuan::where('tipe_aksi', 'edit_tangki')
            ->where('target_id', $id)
            ->delete();

        return redirect()->back()->with(
            'success',
            'Data riwayat tangki selesai berhasil diperbarui! Status izin edit telah di-reset.'
        );
    }

    public function destroyTangki($id)
    {
        $tangkiJadi = TangkiJadi::findOrFail($id);
        $tangkiJadi->delete();

        return redirect()->back()->with(
            'success',
            'Data riwayat tangki selesai berhasil dihapus dan stok bahan kembali normal!'
        );
    }
}
