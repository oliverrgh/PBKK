<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Akses Ditolak (403)') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="container text-center" style="max-width: 520px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
            <div class="display-3 fw-bold text-danger mb-2">403</div>
            <h1 class="h4 fw-bold mb-3">Akses Ditolak</h1>
            <p class="text-muted mb-4"><?= esc($message ?? 'Anda tidak memiliki izin untuk mengakses halaman ini.') ?></p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= site_url('/') ?>" class="btn btn-primary px-4">Kembali ke Beranda</a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary px-4">Halaman Sebelumnya</a>
            </div>
        </div>
    </div>
</body>
</html>
