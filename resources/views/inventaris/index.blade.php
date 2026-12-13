<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris & BOM Workshop - PT. Muntek Berkah Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @php
        $role = auth()->user()->role ?? '';
        $isManager = ($role === 'manager');
        $isAdmin = ($role === 'admin');
        $isOperational = in_array($role, ['manager', 'admin']);
        $canApprove = in_array($role, ['owner', 'manager']);
        $today = date('Y-m-d');

        // Daftar bulan & tahun untuk dropdown filter
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $tahunList = range((int) date('Y'), 2020);
    @endphp

    <div class="container py-4">
        
        <!-- HEADER UTAMA & INFORMASI AKUN / HAK AKSES -->
        <header class="pb-3 mb-4 border-bottom d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h1 class="h3 fw-bold text-primary">PT. Muntek Berkah Utama</h1>
                <p class="text-muted m-0">Sistem Inventaris Bahan Baku & Otomasi Resep Tangki (BOM)</p>
            </div>
            
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
                <!-- Info Status User yang Login -->
                <div class="bg-white border px-3 py-1 rounded shadow-sm text-end me-2">
                    <span class="d-block small text-muted">Login sebagai:</span>
                    <strong>{{ auth()->user()->name }}</strong>
                    @php
                        $badgeClass = match($role) {
                            'owner' => 'dark',
                            'admin' => 'success',
                            default => 'primary'
                        };
                    @endphp
                    <span class="badge bg-{{ $badgeClass }} text-uppercase" style="font-size: 10px;">
                        {{ $role }}
                    </span>
                </div>

                <!-- Tombol Ganti Password -->
                <a href="{{ route('password.change') }}" class="btn btn-outline-warning btn-sm fw-semibold text-dark">Ganti Password</a>

                <!-- Tombol Konfirmasi Persetujuan (Owner & Operational Manager) -->
                @if($canApprove)
                    <a href="{{ route('owner.persetujuan') }}" class="btn btn-warning btn-sm fw-bold text-dark position-relative">
                        Konfirmasi Persetujuan
                        @php
                            $pendingCount = \App\Models\Persetujuan::where('status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </a>
                @endif

                <!-- Tombol Tambah Master & Resep (Operational Manager & Admin) -->
                @if($isOperational)
                    <button class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalBahan">+ Master Bahan</button>
                    
                @endif
                
                <a href="{{ route('resep.index') }}" class="btn btn-dark btn-sm fw-semibold">Kelola Resep &rarr;</a>

                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Keluar dari sistem?')">Logout</button>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- NAVIGASI TOMBOL MENU UTAMA -->
        <div class="card shadow-sm mb-4">
            <div class="card-body bg-white py-3">
                <span class="text-muted small fw-bold d-block mb-2">PILIH MENU TAMPILAN:</span>
                <div class="d-flex flex-wrap gap-2" role="tablist">
                    <button class="btn btn-primary btn-sm active" data-bs-toggle="pill" data-bs-target="#tab-stok" type="button">1. Stok Bahan Baku</button>
                    
                    @if($isOperational)
                        <button class="btn btn-success btn-sm" data-bs-toggle="pill" data-bs-target="#tab-masuk" type="button">2. Input Barang Masuk</button>
                    @endif

                    <button class="btn btn-info btn-sm text-white" data-bs-toggle="pill" data-bs-target="#tab-riwayat-masuk" type="button">Riwayat Barang Masuk</button>
                    
                    @if($isOperational)
                        <button class="btn btn-dark btn-sm" data-bs-toggle="pill" data-bs-target="#tab-tangki" type="button">3. Catat PO Tangki</button>
                    @endif

                    <button class="btn btn-secondary btn-sm" data-bs-toggle="pill" data-bs-target="#tab-riwayat" type="button">Riwayat PO Tangki</button>
                    <button class="btn btn-outline-dark btn-sm" data-bs-toggle="pill" data-bs-target="#tab-resep" type="button">Daftar Resep BOM</button>
                </div>
            </div>
        </div>

        <!-- KONTEN TAB / MENU -->
        <div class="tab-content">
            
            <!-- 1. TABEL STOK BAHAN BAKU -->
            <div class="tab-pane fade show active" id="tab-stok">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="m-0">1. Sisa Stok Bahan Baku di Gudang</h5>
                        <div class="d-flex gap-2 small">
                            <span class="badge bg-danger"></span>
                            <span class="badge bg-warning text-dark"></span>
                            <span class="badge bg-success"></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Kode Barang</th>
                                    <th width="45%">Nama Barang</th>
                                    <th width="15%">Satuan</th>
                                    <th width="15%">Sisa Stok Fisik</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bahanBakus as $index => $b)
                                @php
                                    $stok = (float) $b->stok_akhir;
                                    if ($stok < 0) {
                                        $stokBadgeClass = 'bg-danger text-white';
                                    } elseif ($stok == 0) {
                                        $stokBadgeClass = 'bg-warning text-dark';
                                    } else {
                                        $stokBadgeClass = 'bg-success text-white';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $b->kode_barang }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>{{ $b->satuan }}</td>
                                    <td><span class="badge {{ $stokBadgeClass }} fs-6">{{ $b->stok_akhir }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 2. INPUT BARANG MASUK (Operational Manager & Admin) -->
            @if($isOperational)
            <div class="tab-pane fade" id="tab-masuk">
                <div class="card shadow-sm mb-4 border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="m-0">2. Input Barang Masuk (Pembelian Bahan)</h5>
                    </div>
                    <div class="card-body col-md-8 mx-auto py-4">
                        <form action="{{ route('masuk.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal Pembelian</label>
                                <input type="date" name="tanggal" value="{{ $today }}" max="{{ $today }}" class="form-control date-max-today" required>
                                <div class="form-text">Tanggal tidak boleh melebihi hari ini ({{ $today }}).</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Cari & Pilih Bahan Baku</label>
                                <input class="form-control form-control-lg" list="datalistBahan" name="search_bahan" placeholder="Ketik nama atau kode barang..." required autocomplete="off">
                                <datalist id="datalistBahan">
                                    @foreach($bahanBakus as $b)
                                        <option value="[{{ $b->kode_barang }}] {{ $b->nama_barang }} (Satuan: {{ $b->satuan }})" data-id="{{ $b->id }}"></option>
                                    @endforeach
                                </datalist>
                                <input type="hidden" name="bahan_baku_id" id="bahan_baku_id">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jumlah Masuk</label>
                                <input type="number" step="0.01" name="jumlah" class="form-control" placeholder="Contoh: 10" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Supplier / Toko Pembelian</label>
                                <input type="text" name="supplier" class="form-control" placeholder="Nama Toko / Supplier" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold py-2">Simpan Barang Masuk</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- RIWAYAT BARANG MASUK -->
            <div class="tab-pane fade" id="tab-riwayat-masuk">
                <div class="card shadow-sm mb-4 border-info">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Riwayat Barang Masuk</h5>
                        @if($role === 'owner')
                            <span class="badge bg-dark">Mode View & Konfirmasi</span>
                        @endif
                    </div>
                    <div class="card-body">

                        <!-- FILTER RIWAYAT BARANG MASUK -->
                        <form method="GET" action="{{ url()->current() }}" class="history-filter p-3 bg-light border rounded mb-3" data-prefix="masuk">
<input type="hidden" name="tab" value="riwayat-masuk">
@foreach(['hari','bulan','tahun','q','period','limit'] as $field)
<input type="hidden" name="tangki_{{ $field }}" value="{{ request('tangki_'.$field) }}">
@endforeach
<div class="mb-3"><label class="form-label fw-semibold">Cari riwayat</label><input type="search" name="masuk_q" value="{{ request('masuk_q') }}" class="form-control" placeholder="Nama barang, kode barang atau supplier"></div>
<label class="form-label fw-semibold">Periode</label>
<div class="d-flex flex-wrap gap-2 mb-3">
@foreach(['all'=>'Semua','today'=>'Hari ini','week'=>'7 hari terakhir','monthnow'=>'Bulan ini','yearnow'=>'Tahun ini','custom'=>'Pilih periode'] as $key => $label)
<input class="btn-check" type="radio" name="masuk_period" id="masuk_{{ $key }}" value="{{ $key }}" {{ request('masuk_period', (request()->filled('masuk_hari') || request()->filled('masuk_bulan') || request()->filled('masuk_tahun')) ? 'custom' : 'all') === $key ? 'checked' : '' }}>
<label class="btn btn-outline-secondary btn-sm" for="masuk_{{ $key }}">{{ $label }}</label>
@endforeach
</div>
<div class="row g-2 mb-3 custom-period"><div class="col-md-3 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Hari (Tanggal)</label>
                                <input type="date" name="masuk_hari" value="{{ request('masuk_hari') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Bulan</label>
                                <select name="masuk_bulan" class="form-select form-select-sm">
                                    <option value="">-- Semua Bulan --</option>
                                    @foreach($bulanList as $no => $nama)
                                        <option value="{{ $no }}" {{ (string) request('masuk_bulan') === (string) $no ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Tahun</label>
                                <select name="masuk_tahun" class="form-select form-select-sm">
                                    <option value="">-- Semua --</option>
                                    @foreach($tahunList as $th)
                                        <option value="{{ $th }}" {{ (string) request('masuk_tahun') === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 form-text">Pilih tanggal tertentu, atau kosongkan tanggal untuk memilih bulan dan tahun.</div></div>
<div class="d-flex flex-wrap align-items-end gap-2"><div><label class="form-label small">Data per halaman</label><select name="masuk_limit" class="form-select form-select-sm">@foreach([10,25,50,100] as $n)<option value="{{ $n }}" {{ (int) request('masuk_limit',10) === $n ? 'selected' : '' }}>{{ $n }} data</option>@endforeach</select></div>
<button type="submit" class="btn btn-info">Cari Data</button><a class="btn btn-outline-secondary" href="{{ url()->current() . '?' . http_build_query(array_merge(request()->only(['tangki_hari','tangki_bulan','tangki_tahun','tangki_q','tangki_period','tangki_limit']), ['tab'=>'riwayat-masuk'])) }}">Reset</a></div>
</form>

                        <div class="small text-muted mb-2">
                            Menampilkan {{ $barangMasuks->firstItem() ?? 0 }} - {{ $barangMasuks->lastItem() ?? 0 }} dari {{ $barangMasuks->total() }} data
                        </div>

                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="35%">Nama Bahan Baku</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="15%">Supplier</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barangMasuks as $index => $m)
                                <tr>
                                    <td>{{ $barangMasuks->firstItem() + $index }}</td>
                                    <td>{{ $m->tanggal }}</td>
                                    <td>{{ optional($m->bahanBaku)->nama_barang ?? '-' }}</td>
                                    <td class="fw-bold text-success">{{ $m->jumlah }} {{ optional($m->bahanBaku)->satuan }}</td>
                                    <td>{{ $m->supplier }}</td>
                                    <td class="text-center">
                                        @if($isManager)
                                            <button class="btn btn-warning btn-sm fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#editModalMasuk{{ $m->id }}">Edit</button>
                                            <form action="{{ route('masuk.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data barang masuk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold mb-1">Hapus</button>
                                            </form>
                                        @elseif($isAdmin)
                                            @php
                                                $izinEditMasuk = \App\Models\Persetujuan::where('tipe_aksi', 'edit_masuk')
                                                    ->where('target_id', $m->id)
                                                    ->where('status', 'approved')
                                                    ->first();
                                                $izinHapusMasuk = \App\Models\Persetujuan::where('tipe_aksi', 'hapus_masuk')
                                                    ->where('target_id', $m->id)
                                                    ->where('status', 'approved')
                                                    ->first();
                                            @endphp

                                            @if($izinEditMasuk)
                                                <button class="btn btn-warning btn-sm fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#editModalMasuk{{ $m->id }}">Edit</button>
                                            @else
                                                <form action="{{ route('minta.edit.masuk', $m->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning btn-sm fw-bold mb-1" onclick="return confirm('Kirim permintaan edit barang masuk?')">Minta Edit</button>
                                                </form>
                                            @endif

                                            @if($izinHapusMasuk)
                                                <form action="{{ route('masuk.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm fw-bold mb-1">Hapus</button>
                                                </form>
                                            @else
                                                <form action="{{ route('minta.hapus.masuk', $m->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-danger btn-sm fw-bold mb-1" onclick="return confirm('Kirim permintaan hapus barang masuk?')">Minta Hapus</button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-muted small">View & Konfirmasi</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        @if(request()->filled('masuk_q') || request('masuk_period','all') !== 'all' || request()->filled('masuk_hari') || request()->filled('masuk_bulan') || request()->filled('masuk_tahun'))
                                            Tidak ada data barang masuk untuk filter yang dipilih.
                                        @else
                                            Belum ada riwayat barang masuk.
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- PAGINATION BARANG MASUK -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $barangMasuks->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Catat PO Tangki (Operational Manager & Admin) -->
            @if($isOperational)
            <div class="tab-pane fade" id="tab-tangki">
                <div class="card shadow-sm mb-4 border-dark">
                    <div class="card-header bg-dark text-white">
                        <h5 class="m-0">3. Catat PO Tangki (Potong Stok Otomatis)</h5>
                    </div>
                    <div class="card-body col-md-8 mx-auto py-4">
                        <form action="{{ route('tangki.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal Mulai Produksi</label>
                                <input type="date" name="tanggal_selesai" value="{{ $today }}" max="{{ $today }}" class="form-control date-max-today" required>
                                <div class="form-text">Tanggal tidak boleh melebihi hari ini ({{ $today }}).</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jenis / Nama Tangki Jadi</label>
                                <input class="form-control" list="datalistTangkiSelesai" name="nama_tangki" placeholder="Pilih atau ketik jenis tangki..." required autocomplete="off">
                                <datalist id="datalistTangkiSelesai">
                                    @php
                                        $listJenisTangki = \App\Models\ResepTangki::select('jenis_tangki')->distinct()->pluck('jenis_tangki');
                                    @endphp
                                    @foreach($listJenisTangki as $jt)
                                        <option value="{{ $jt }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jumlah Unit Selesai</label>
                                <input type="number" name="jumlah_unit" value="1" min="1" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. Serial / PO Klien</label>
                                <input type="text" name="no_serial_or_po" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-bold py-2">Catat PO Tangki (Potong Stok)</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- RIWAYAT TANGKI JADI -->
            <div class="tab-pane fade" id="tab-riwayat">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="m-0">Riwayat Tangki Jadi Selesai Diproduksi</h5>
                    </div>
                    <div class="card-body">

                        <!-- FILTER RIWAYAT TANGKI JADI -->
                        <form method="GET" action="{{ url()->current() }}" class="history-filter p-3 bg-light border rounded mb-3" data-prefix="tangki">
<input type="hidden" name="tab" value="riwayat">
@foreach(['hari','bulan','tahun','q','period','limit'] as $field)
<input type="hidden" name="masuk_{{ $field }}" value="{{ request('masuk_'.$field) }}">
@endforeach
<div class="mb-3"><label class="form-label fw-semibold">Cari riwayat</label><input type="search" name="tangki_q" value="{{ request('tangki_q') }}" class="form-control" placeholder="Nama tangki atau nomor PO"></div>
<label class="form-label fw-semibold">Periode</label>
<div class="d-flex flex-wrap gap-2 mb-3">
@foreach(['all'=>'Semua','today'=>'Hari ini','week'=>'7 hari terakhir','monthnow'=>'Bulan ini','yearnow'=>'Tahun ini','custom'=>'Pilih periode'] as $key => $label)
<input class="btn-check" type="radio" name="tangki_period" id="tangki_{{ $key }}" value="{{ $key }}" {{ request('tangki_period', (request()->filled('tangki_hari') || request()->filled('tangki_bulan') || request()->filled('tangki_tahun')) ? 'custom' : 'all') === $key ? 'checked' : '' }}>
<label class="btn btn-outline-secondary btn-sm" for="tangki_{{ $key }}">{{ $label }}</label>
@endforeach
</div>
<div class="row g-2 mb-3 custom-period"><div class="col-md-3 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Hari (Tanggal)</label>
                                <input type="date" name="tangki_hari" value="{{ request('tangki_hari') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Bulan</label>
                                <select name="tangki_bulan" class="form-select form-select-sm">
                                    <option value="">-- Semua Bulan --</option>
                                    @foreach($bulanList as $no => $nama)
                                        <option value="{{ $no }}" {{ (string) request('tangki_bulan') === (string) $no ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small fw-semibold mb-1">Per Tahun</label>
                                <select name="tangki_tahun" class="form-select form-select-sm">
                                    <option value="">-- Semua --</option>
                                    @foreach($tahunList as $th)
                                        <option value="{{ $th }}" {{ (string) request('tangki_tahun') === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 form-text">Pilih tanggal tertentu, atau kosongkan tanggal untuk memilih bulan dan tahun.</div></div>
<div class="d-flex flex-wrap align-items-end gap-2"><div><label class="form-label small">Data per halaman</label><select name="tangki_limit" class="form-select form-select-sm">@foreach([10,25,50,100] as $n)<option value="{{ $n }}" {{ (int) request('tangki_limit',10) === $n ? 'selected' : '' }}>{{ $n }} data</option>@endforeach</select></div>
<button type="submit" class="btn btn-secondary">Cari Data</button><a class="btn btn-outline-secondary" href="{{ url()->current() . '?' . http_build_query(array_merge(request()->only(['masuk_hari','masuk_bulan','masuk_tahun','masuk_q','masuk_period','masuk_limit']), ['tab'=>'riwayat'])) }}">Reset</a></div>
</form>

                        <div class="small text-muted mb-2">
                            Menampilkan {{ $tangkiJadis->firstItem() ?? 0 }} - {{ $tangkiJadis->lastItem() ?? 0 }} dari {{ $tangkiJadis->total() }} data
                        </div>

                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="35%">Nama Tangki</th>
                                    <th width="15%">Jumlah Unit</th>
                                    <th width="15%">No. Serial / PO</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tangkiJadis as $index => $t)
                                <tr>
                                    <td>{{ $tangkiJadis->firstItem() + $index }}</td>
                                    <td>{{ $t->tanggal_selesai }}</td>
                                    <td>{{ $t->nama_tangki }}</td>
                                    <td class="fw-bold text-primary">{{ $t->jumlah_unit }} Unit</td>
                                    <td>{{ $t->no_serial_or_po }}</td>
                                    <td class="text-center">
                                        @if($isManager)
                                            <button class="btn btn-warning btn-sm fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#editModalTangki{{ $t->id }}">Edit</button>
                                            <form action="{{ route('tangki.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus riwayat tangki ini? Stok akan kembali.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold mb-1">Hapus</button>
                                            </form>
                                        @elseif($isAdmin)
                                            @php
                                                $izinEditTangki = \App\Models\Persetujuan::where('tipe_aksi', 'edit_tangki')
                                                    ->where('target_id', $t->id)
                                                    ->where('status', 'approved')
                                                    ->first();
                                                $izinHapusTangki = \App\Models\Persetujuan::where('tipe_aksi', 'hapus_tangki')
                                                    ->where('target_id', $t->id)
                                                    ->where('status', 'approved')
                                                    ->first();
                                            @endphp

                                            @if($izinEditTangki)
                                                <button class="btn btn-warning btn-sm fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#editModalTangki{{ $t->id }}">Edit</button>
                                            @else
                                                <form action="{{ route('minta.edit.tangki', $t->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning btn-sm fw-bold mb-1" onclick="return confirm('Kirim permintaan edit tangki?')">Minta Edit</button>
                                                </form>
                                            @endif

                                            @if($izinHapusTangki)
                                                <form action="{{ route('tangki.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus riwayat tangki ini? Stok akan kembali.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm fw-bold mb-1">Hapus</button>
                                                </form>
                                            @else
                                                <form action="{{ route('minta.hapus.tangki', $t->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-danger btn-sm fw-bold mb-1" onclick="return confirm('Kirim permintaan hapus tangki?')">Minta Hapus</button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-muted small">View & Konfirmasi</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        @if(request()->filled('tangki_q') || request('tangki_period','all') !== 'all' || request()->filled('tangki_hari') || request()->filled('tangki_bulan') || request()->filled('tangki_tahun'))
                                            Tidak ada data tangki untuk filter yang dipilih.
                                        @else
                                            Belum ada riwayat tangki selesai diproduksi.
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- PAGINATION TANGKI JADI -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $tangkiJadis->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- DAFTAR MASTER RESEP TANGKI (BOM) -->
            <div class="tab-pane fade" id="tab-resep">
                <div class="card shadow-sm mb-4 border-dark">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Daftar Master Resep Standar (BOM) Terdaftar</h5>
                        <a href="{{ route('resep.index') }}" class="btn btn-sm btn-light fw-bold text-dark">Kelola Penuh Resep &rarr;</a>
                    </div>
                    <div class="card-body">
                        @php
                            $resepList = \App\Models\ResepTangki::with('bahanBaku')->get()->groupBy('jenis_tangki');
                        @endphp

                        @forelse($resepList as $jenisTangki => $items)
                            <div class="mb-4">
                                <h5 class="text-primary border-bottom pb-2 mt-2">{{ $jenisTangki }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%" class="text-center">No</th>
                                                <th width="60%">Nama Bahan Baku / Komponen</th>
                                                <th width="20%">Jumlah Kebutuhan</th>
                                                <th width="15%">Satuan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $index => $r)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ optional($r->bahanBaku)->nama_barang ?? '-' }}</td>
                                                <td class="fw-bold text-success">{{ $r->jumlah_kebutuhan }}</td>
                                                <td>{{ optional($r->bahanBaku)->satuan ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                Belum ada resep BOM yang tersimpan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL EDIT TANGKI JADI -->
    @foreach($tangkiJadis as $t)
    <div class="modal fade" id="editModalTangki{{ $t->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('tangki.update', $t->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold">Edit Riwayat Tangki Selesai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ min($t->tanggal_selesai, $today) }}" max="{{ $today }}" class="form-control date-max-today" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama / Jenis Tangki</label>
                        <input type="text" name="nama_tangki" value="{{ $t->nama_tangki }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Unit</label>
                        <input type="number" name="jumlah_unit" value="{{ $t->jumlah_unit }}" min="1" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. Serial / PO Klien</label>
                        <input type="text" name="no_serial_or_po" value="{{ $t->no_serial_or_po }}" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <!-- MODAL EDIT BARANG MASUK -->
    @foreach($barangMasuks as $m)
    <div class="modal fade" id="editModalMasuk{{ $m->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('masuk.update', $m->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold">Edit Pembelian Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ min($m->tanggal, $today) }}" max="{{ $today }}" class="form-control date-max-today" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Bahan Baku</label>
                        <select name="bahan_baku_id" class="form-control" required>
                            @foreach($bahanBakus as $b)
                                <option value="{{ $b->id }}" {{ $m->bahan_baku_id == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} ({{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah</label>
                        <input type="number" step="0.01" name="jumlah" value="{{ $m->jumlah }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Supplier</label>
                        <input type="text" name="supplier" value="{{ $m->supplier }}" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <!-- MODAL TAMBAH BAHAN BAKU (OPERATIONAL MANAGER & ADMIN) -->
    @if($isOperational)
    <div class="modal fade" id="modalBahan" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('bahan.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Master Bahan Baku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Pelat Besi 6mm / Flange 3 inch" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Lembar / Pcs" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Bahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL BUAT RESEP TANGKI (OPERATIONAL MANAGER & ADMIN) -->
    <div class="modal fade" id="modalResep" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('resep.inventaris.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Buat Resep Tangki (BOM)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jenis / Nama Tangki Jadi</label>
                        <input type="text" name="jenis_tangki" class="form-control" placeholder="Contoh: Tangki Solar 5000L" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Bahan Baku</label>
                        <select name="bahan_baku_id" class="form-control" required>
                            @foreach($bahanBakus as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_barang }} ({{ $b->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Kebutuhan per 1 Unit Tangki</label>
                        <input type="number" step="0.01" name="jumlah_kebutuhan" class="form-control" placeholder="Contoh: 2" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary">Simpan Resep</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk menangkap ID bahan baku dari datalist secara otomatis
        document.querySelector('input[name="search_bahan"]')?.addEventListener('input', function(e) {
            var inputVal = e.target.value;
            var options = document.querySelectorAll('#datalistBahan option');
            var hiddenInput = document.getElementById('bahan_baku_id');
            if (hiddenInput) hiddenInput.value = '';

            for (var i = 0; i < options.length; i++) {
                if (options[i].value === inputVal) {
                    if (hiddenInput) hiddenInput.value = options[i].getAttribute('data-id');
                    break;
                }
            }
        });

        // Cegah input tanggal melebihi tanggal lokal hari ini (YYYY-MM-DD)
        (function() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const localToday = `${year}-${month}-${day}`;

            document.querySelectorAll('input[type="date"].date-max-today').forEach(function(input) {
                input.setAttribute('max', localToday);
                input.addEventListener('change', function() {
                    if (this.value && this.value > localToday) {
                        alert('Tanggal tidak boleh melebihi hari ini (' + localToday + ').');
                        this.value = localToday;
                    }
                });
            });
        })();

        // Buka tab yang sesuai setelah filter / pindah halaman (?tab=riwayat-masuk atau ?tab=riwayat)
        (function() {
            const tab = new URLSearchParams(window.location.search).get('tab');
            if (!tab) return;
            const btn = document.querySelector('[data-bs-target="#tab-' + tab + '"]');
            if (btn) bootstrap.Tab.getOrCreateInstance(btn).show();
        })();
    document.querySelectorAll('.history-filter').forEach(form => {
 const prefix = form.dataset.prefix;
 const custom = form.querySelector('.custom-period');
 const day = form.elements[prefix + '_hari'];
 const month = form.elements[prefix + '_bulan'];
 const year = form.elements[prefix + '_tahun'];
 function sync() {
  const active = form.elements[prefix + '_period'].value === 'custom';
  custom.hidden = !active;
  day.disabled = !active;
  month.disabled = year.disabled = !active || !!day.value;
 }
 form.addEventListener('change', sync);
 sync();
});
</script>
</body>
</html>