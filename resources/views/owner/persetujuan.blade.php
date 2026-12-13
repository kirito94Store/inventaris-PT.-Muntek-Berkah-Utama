<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Persetujuan Owner - PT. Muntek Berkah Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-primary">Konfirmasi Persetujuan</h2>
                <p class="text-muted m-0"></p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm fw-bold">&larr; Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Pemohon</th>
                            <th width="25%">Tipe Aksi</th>
                            <th width="15%">Target ID</th>
                            <th width="15%">Waktu Request</th>
                            <th width="20%" class="text-center">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listPersetujuan as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ optional($p->user)->name ?? 'Manager' }}</strong></td>
                            <td>
                                <span class="badge bg-warning text-dark text-uppercase">
                                    {{ str_replace('_', ' ', $p->tipe_aksi) }}
                                </span>
                            </td>
                            <td>ID: #{{ $p->target_id }}</td>
                            <td>{{ $p->created_at->format('d-m-Y H:i') }}</td>
                            <td class="text-center">
                                <form action="{{ route('owner.proses', [$p->id, 'approve']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm fw-bold" onclick="return confirm('Setujui permintaan ini?')">Setujui</button>
                                </form>
                                <form action="{{ route('owner.proses', [$p->id, 'reject']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Tolak permintaan ini?')">Tolak</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada permintaan persetujuan yang pending saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>