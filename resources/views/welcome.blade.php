<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PT. Muntek Berkah Utama - Inventaris & BOM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS untuk Tombol & Komponen Rapinya -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Styles -->
        <style>
            *,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}html{line-height:1.5;-webkit-text-size-adjust:100%;font-family:Figtree, sans-serif}body{margin:0;line-height:inherit}
        </style>
    </head>
    <body class="antialiased bg-light">
        <div class="container my-4">
            <!-- Header Navigasi Atas (Tombol Resep Diletakkan Disini) -->
            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white shadow-sm rounded">
                <div>
                    <h3 class="fw-bold text-primary mb-0">PT. MUNTEK BERKAH UTAMA</h3>
                    <small class="text-muted">Sistem Inventaris Bahan Baku & Otomasi Resep Tangki (BOM)</small>
                </div>
                <div>
                    <!-- TOMBOL BUAT / KELOLA RESEP TANGKI -->
                    <a href="{{ route('resep.index') }}" class="btn btn-sm btn-outline-primary fw-semibold px-3 py-2">
                        + Buat Resep Tangki
                    </a>
                </div>
            </div>

            <!-- Konten Utama Aplikasi Anda -->
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <h4 class="text-dark fw-bold">Selamat Datang di Sistem Inventaris Workshop</h4>
                    <p class="text-muted">Gunakan tombol di pojok kanan atas di atas untuk mengelola dan melihat Master Resep Standar (BOM) seluruh jenis tangki dan pompa.</p>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>