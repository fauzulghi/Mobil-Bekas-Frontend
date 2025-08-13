<?php
require_once 'functions.php';
checkAdminSession();

// Ambil data mobil dari API
$response = callAPI('GET', '/mobil');
$mobilList = $response['status'] === 200 ? $response['data'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Mobil Bekas MMD - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        /* Gaya Header */
        header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/img/mobil-header.jpg');
            background-size: cover;
            color: white;
            text-align: center;
            padding: 100px 20px;
            margin-bottom: 30px;
        }
        
        /* Gaya Navigasi */
        nav.navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Gaya Tabel */
        .table-responsive {
            overflow-x: auto;
        }
        
        .table th {
            background-color: #343a40;
            color: white;
        }
        
        /* Gaya Gambar */
        .car-image {
            max-width: 100px;
            max-height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #dee2e6;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .car-image:hover {
            transform: scale(3);
            position: relative;
            z-index: 1000;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        
        .no-image {
            color: #6c757d;
            font-style: italic;
        }
        
        /* Gaya Footer */
        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        /* Gaya Responsif */
        @media (max-width: 768px) {
            header {
                padding: 60px 15px;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header id="beranda">
        <h1>Dealer Mobil Bekas DymZul</h1>
        <p class="lead">Admin Panel</p>
    </header>

    <!-- Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Mobil</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mt-4">
        <?php displayMessage(); ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Mobil</h2>
            <a href="create.php" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Mobil
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mobilList)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data mobil</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mobilList as $mobil): ?>
                            <tr>
                                <td><?= htmlspecialchars($mobil['id']) ?></td>
                                <td>
                                    <?php if (!empty($mobil['gambar'])): ?>
                                        <img src="<?= htmlspecialchars($mobil['gambar']) ?>" 
                                             alt="<?= htmlspecialchars($mobil['nama']) ?>" 
                                             class="car-image"
                                             onerror="this.onerror=null;this.parentElement.innerHTML='<span class=\'no-image\'>Gambar rusak</span>';"
                                             title="Klik untuk memperbesar">
                                    <?php else: ?>
                                        <span class="no-image">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($mobil['nama']) ?></td>
                                <td><?= htmlspecialchars($mobil['type']) ?></td>
                                <td><?= htmlspecialchars($mobil['tahun']) ?></td>
                                <td>Rp <?= number_format($mobil['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $mobil['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="delete.php?id=<?= $mobil['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>Dealer Mobil Bekas DymZul &copy; <?= date('Y') ?></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>