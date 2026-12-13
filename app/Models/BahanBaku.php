<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_bakus';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'stok_awal',
    ];

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'bahan_baku_id');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'bahan_baku_id');
    }

    public function resepTangki()
    {
        return $this->hasMany(ResepTangki::class, 'bahan_baku_id');
    }

    // Hitung Sisa Stok Fisik Real-Time
    public function getStokAkhirAttribute()
    {
        // 1. Total Pembelian / Barang Masuk
        $totalMasuk = $this->barangMasuk()->sum('jumlah');

        // 2. Total Barang Keluar Manual (jika ada)
        $totalKeluarManual = $this->barangKeluar()->sum('jumlah');

        // 3. Hitung Pemakaian dari Resep BOM berdasarkan Tangki Selesai
        $pemakaianResep = 0;
        $semuaTangkiSelesai = TangkiJadi::all();

        foreach ($semuaTangkiSelesai as $tangki) {
            // Cari resep yang jenis tangkinya cocok DAN bahan_baku_id nya persis dengan ID bahan ini
            $resep = ResepTangki::where('jenis_tangki', $tangki->nama_tangki)
                                ->where('bahan_baku_id', $this->id)
                                ->first();

            if ($resep) {
                // Pastikan jumlah_unit minimal 1 jika tidak terisi
                $qtyUnit = $tangki->jumlah_unit > 0 ? $tangki->jumlah_unit : 1;
                $pemakaianResep += ($resep->jumlah_kebutuhan * $qtyUnit);
            }
        }

        // Rumus Akhir: Stok Awal + Masuk - Keluar Manual - Pemakaian Resep
        return $this->stok_awal + $totalMasuk - $totalKeluarManual - $pemakaianResep;
    }
}