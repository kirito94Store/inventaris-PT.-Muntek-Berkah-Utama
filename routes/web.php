<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\ResepTangkiController;
use App\Models\Persetujuan;
use App\Models\BarangMasuk;
use App\Models\TangkiJadi;

// Route Auth Publik
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/lupa-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang membutuhkan Login
Route::middleware(['auth'])->group(function () {
    Route::get('/', [InventarisController::class, 'index'])->name('home');

    // Menu khusus Operational Manager & Admin (Input & Transaksi)
    Route::post('/bahan', [InventarisController::class, 'storeBahan'])->name('bahan.store');
    Route::post('/resep', [InventarisController::class, 'storeResep'])->name('resep.inventaris.store');
    Route::post('/masuk', [InventarisController::class, 'storeMasuk'])->name('masuk.store');
    Route::post('/keluar', [InventarisController::class, 'storeKeluar'])->name('keluar.store');
    Route::post('/tangki', [InventarisController::class, 'storeTangki'])->name('tangki.store');

    // Rute Proses Update & Hapus Langsung (Operational Manager & Admin bila sudah di-approve)
    Route::put('/masuk/{id}', [InventarisController::class, 'updateMasuk'])->name('masuk.update');
    Route::put('/tangki/{id}', [InventarisController::class, 'updateTangki'])->name('tangki.update');

    Route::delete('/masuk/{id}', function($id) {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }

        if (auth()->user()->role === 'admin') {
            $izin = Persetujuan::where('tipe_aksi', 'hapus_masuk')
                ->where('target_id', $id)
                ->where('status', 'approved')
                ->first();

            if (!$izin) {
                return back()->with('error', 'Hapus barang masuk untuk Admin memerlukan persetujuan terlebih dahulu.');
            }
        }

        $masuk = BarangMasuk::findOrFail($id);
        $masuk->delete();

        return back()->with('success', 'Riwayat barang masuk berhasil dihapus.');
    })->name('masuk.destroy');

    Route::delete('/tangki/{id}', function($id) {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }

        if (auth()->user()->role === 'admin') {
            $izin = Persetujuan::where('tipe_aksi', 'hapus_tangki')
                ->where('target_id', $id)
                ->where('status', 'approved')
                ->first();

            if (!$izin) {
                return back()->with('error', 'Hapus riwayat tangki untuk Admin memerlukan persetujuan terlebih dahulu.');
            }
        }

        $tangki = TangkiJadi::findOrFail($id);
        $tangki->delete();

        return back()->with('success', 'Riwayat tangki jadi berhasil dihapus.');
    })->name('tangki.destroy');

    // Manager / Admin mengajukan request edit/hapus Barang Masuk
    Route::post('/minta-izin-edit-masuk/{id}', function($id) {
        Persetujuan::create([
            'user_id' => auth()->id(),
            'tipe_aksi' => 'edit_masuk',
            'target_id' => $id,
            'status' => 'pending'
        ]);
        return back()->with('success', 'Permintaan edit riwayat barang masuk telah dikirim untuk dikonfirmasi.');
    })->name('minta.edit.masuk');

    Route::post('/minta-izin-hapus-masuk/{id}', function($id) {
        Persetujuan::create([
            'user_id' => auth()->id(),
            'tipe_aksi' => 'hapus_masuk',
            'target_id' => $id,
            'status' => 'pending'
        ]);
        return back()->with('success', 'Permintaan hapus riwayat barang masuk telah dikirim.');
    })->name('minta.hapus.masuk');

    // Manager / Admin mengajukan request edit/hapus Tangki Jadi
    Route::post('/minta-izin-edit-tangki/{id}', function($id) {
        Persetujuan::create([
            'user_id' => auth()->id(),
            'tipe_aksi' => 'edit_tangki',
            'target_id' => $id,
            'status' => 'pending'
        ]);
        return back()->with('success', 'Permintaan edit riwayat tangki jadi telah dikirim.');
    })->name('minta.edit.tangki');

    Route::post('/minta-izin-hapus-tangki/{id}', function($id) {
        Persetujuan::create([
            'user_id' => auth()->id(),
            'tipe_aksi' => 'hapus_tangki',
            'target_id' => $id,
            'status' => 'pending'
        ]);
        return back()->with('success', 'Permintaan hapus riwayat tangki jadi telah dikirim.');
    })->name('minta.hapus.tangki');

    // Menu Konfirmasi Persetujuan (Hanya Owner dan Operational Manager)
    Route::get('/owner/persetujuan', function() {
        if (!in_array(auth()->user()->role, ['owner', 'manager'])) {
            return redirect()->route('home')->with('error', 'Akses khusus Owner atau Operational Manager.');
        }
        $listPersetujuan = Persetujuan::with('user')->where('status', 'pending')->get();
        return view('owner.persetujuan', compact('listPersetujuan'));
    })->name('owner.persetujuan');

    Route::post('/owner/persetujuan/{id}/{aksi}', function($id, $aksi) {
        if (!in_array(auth()->user()->role, ['owner', 'manager'])) {
            abort(403);
        }

        $p = Persetujuan::findOrFail($id);

        if ($aksi === 'approve') {
            $dataUpdate = ['status' => 'approved'];
            if (Schema::hasColumn('persetujuans', 'approved_by')) {
                $dataUpdate['approved_by'] = auth()->id();
            }
            $p->update($dataUpdate);

            // Eksekusi otomatis hapus jika disetujui
            if ($p->tipe_aksi === 'hapus_masuk') {
                BarangMasuk::where('id', $p->target_id)->delete();
            }
            if ($p->tipe_aksi === 'hapus_tangki') {
                TangkiJadi::where('id', $p->target_id)->delete();
            }
        } elseif ($aksi === 'reject') {
            $dataUpdate = ['status' => 'rejected'];
            if (Schema::hasColumn('persetujuans', 'approved_by')) {
                $dataUpdate['approved_by'] = auth()->id();
            }
            $p->update($dataUpdate);
        }

        return back()->with('success', 'Status persetujuan berhasil diperbarui.');
    })->name('owner.proses');

    // Master Resep Tangki
    Route::get('/resep-tangki', [ResepTangkiController::class, 'index'])->name('resep.index');
    Route::post('/resep-tangki', [ResepTangkiController::class, 'store'])->name('resep.store');
    Route::delete('/resep-tangki/{id}', [ResepTangkiController::class, 'destroy'])->name('resep.destroy');

    // Rute Ganti Password Mandiri
    Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/ganti-password', [AuthController::class, 'updatePassword'])->name('password.update.action');
});