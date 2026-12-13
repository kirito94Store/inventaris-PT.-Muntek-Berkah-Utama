<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Resep Tangki (BOM) - PT. Muntek Berkah Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Master Resep Standar (BOM) PT. Muntek Berkah Utama</h2>
            <a href="{{ url('/') }}" class="btn btn-secondary">&larr; Kembali ke Beranda Utama</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Form Tambah / Ubah Resep BOM -->
        <div class="card shadow-sm mb-4 border-primary">
            <div class="card-header bg-primary text-white fw-bold">Tambah / Ubah Komponen Resep BOM</div>
            <div class="card-body">
                <form action="{{ route('resep.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jenis / Nama Tangki / Produk</label>
                            <input type="text" name="jenis_tangki" class="form-control" placeholder="Contoh: Air Receiver Tank 1000 Liter" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Pilih Bahan Baku</label>
                            <select name="bahan_baku_id" class="form-control" required>
                                <option value="">-- Pilih Bahan Baku dari Master --</option>
                                @foreach($bahanBakus as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }} (Satuan: {{ $b->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Jumlah Kebutuhan</label>
                            <input type="number" step="0.01" name="jumlah_kebutuhan" class="form-control" placeholder="Contoh: 2.5" required>
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Resep</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Resep BOM Dikelompokkan Berdasarkan Jenis Tangki -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Daftar Seluruh Master Resep Standar (BOM) Terdaftar</div>
            <div class="card-body">
                @forelse($resepList as $jenisTangki => $items)
                    <div class="mb-4">
                        <h4 class="text-primary border-bottom pb-2 mt-3">{{ $jenisTangki }}</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="50%">Nama Bahan Baku / Komponen</th>
                                        <th width="20%">Jumlah Kebutuhan</th>
                                        <th width="15%">Satuan</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $index => $resep)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ optional($resep->bahanBaku)->nama_barang ?? '-' }}</td>
                                            <td class="fw-bold text-success">{{ $resep->jumlah_kebutuhan }}</td>
                                            <td>{{ optional($resep->bahanBaku)->satuan ?? '-' }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('resep.destroy', $resep->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komponen resep ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        Belum ada resep BOM yang tersimpan. Silakan jalankan seeder atau tambahkan melalui form di atas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>