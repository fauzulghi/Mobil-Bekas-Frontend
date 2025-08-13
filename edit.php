<?php
require_once 'functions.php';
checkAdminSession();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

// Ambil data mobil yang akan diedit
$response = callAPI('GET', '/mobil/' . $id);
if ($response['status'] !== 200) {
    $_SESSION['message'] = "Mobil tidak ditemukan";
    $_SESSION['message_type'] = "danger";
    header("Location: dashboard.php");
    exit();
}

$mobil = $response['data'];

// Proses form edit mobil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama' => $_POST['nama'],
        'type' => $_POST['type'],
        'tahun' => (int)$_POST['tahun'],
        'harga' => (float)$_POST['harga'],
        'gambar' => $_POST['gambar'] ?? null
    ];
    
    $response = callAPI('PUT', '/admin/mobil/' . $id, $data);
    
    if ($response['status'] === 200) {
        $_SESSION['message'] = "Mobil berhasil diperbarui";
        $_SESSION['message_type'] = "success";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = $response['data']['error'] ?? "Gagal memperbarui mobil";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Mobil</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Mobil</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Mobil</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($mobil['nama']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="type" class="form-label">Tipe Mobil</label>
                                <input type="text" class="form-control" id="type" name="type" value="<?= htmlspecialchars($mobil['type']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" min="1900" max="2099" value="<?= htmlspecialchars($mobil['tahun']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" value="<?= htmlspecialchars($mobil['harga']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">URL Gambar (opsional)</label>
                                <input type="url" class="form-control" id="gambar" name="gambar" value="<?= htmlspecialchars($mobil['gambar'] ?? '') ?>">
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>