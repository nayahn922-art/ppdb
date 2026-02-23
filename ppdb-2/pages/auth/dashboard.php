<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPDB - SMK ISFI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #0d6efd; color: white; }
        .sidebar a { color: white; text-decoration: none; padding: 10px; display: block; }
        .sidebar a:hover { background-color: #0b5ed7; border-radius: 5px; }
        .card-status { border-left: 5px solid #0d6efd; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h4 class="text-center mb-4">PPDB SMK ISFI</h4>
            <hr>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link active">📊 Dashboard</a>
                <a href="biodata.php" class="nav-link">📝 Lengkapi Biodata</a>
                <a href="berkas.php" class="nav-link">📂 Upload Berkas</a>
                <a href="pengumuman.php" class="nav-link">📢 Pengumuman</a>
                <br>
                <a href="logout.php" class="nav-link text-danger bg-white rounded">🚪 Logout</a>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Selamat Datang, Peserta Didik!</h3>
                <span class="badge bg-primary">Tahun Ajaran 2026/2027</span>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card card-status shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Status Pendaftaran</h5>
                            <p class="card-text">Halo, akun Anda sudah aktif. Silakan lengkapi biodata dan berkas untuk melanjutkan proses seleksi.</p>
                            <div class="alert alert-warning" role="alert">
                                ⚠️ Biodata Belum Lengkap
                            </div>
                            <a href="biodata.php" class="btn btn-primary">Lengkapi Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm text-center mb-3">
                        <div class="card-body">
                            <h2 class="display-6">1</h2>
                            <p>Langkah 1: Akun</p>
                            <span class="badge bg-success">Selesai</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm text-center mb-3">
                        <div class="card-body">
                            <h2 class="display-6">2</h2>
                            <p>Langkah 2: Biodata</p>
                            <span class="badge bg-secondary">Belum</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm text-center mb-3">
                        <div class="card-body">
                            <h2 class="display-6">3</h2>
                            <p>Langkah 3: Verifikasi</p>
                            <span class="badge bg-secondary">Menunggu</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>