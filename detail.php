<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM mahasiswa WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Absensi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Absensi Mahasiswa</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1 class="mb-4">Detail Absensi Mahasiswa</h1>
        <div class="card">
            <div class="card-body">
                <p><strong>ID:</strong> <?php echo $row['id']; ?></p>
                <p><strong>Nama Mahasiswa:</strong> <?php echo $row['nama_mahasiswa']; ?></p>
                <p><strong>NIM:</strong> <?php echo $row['nim']; ?></p>
                <p><strong>Tanggal Absen:</strong> <?php echo $row['tanggal_absen']; ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?php echo ($row['status'] == 'hadir') ? 'success' : (($row['status'] == 'izin') ? 'warning' : 'danger'); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </p>
                <p><strong>Gambar:</strong></p>
                <?php if ($row['gambar']): ?>
                    <img src="gambar/<?php echo $row['gambar']; ?>" class="img-fluid rounded" width="300">
                <?php else: ?>
                    <span class="text-muted">Tidak ada gambar</span>
                <?php endif; ?>
            </div>
        </div>
        <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>