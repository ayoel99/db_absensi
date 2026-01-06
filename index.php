<?php
include 'koneksi.php';

$query = "SELECT id, nama_mahasiswa, nim, tanggal_absen, status, gambar 
          FROM mahasiswa 
          ORDER BY tanggal_absen DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Absensi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="#">Sistem Absensi Mahasiswa</a>
    </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Daftar Absensi Mahasiswa</h1>
    <a href="tambah.php" class="btn btn-success mb-3">Tambah Absensi</a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Tanggal Absen</th>
                    <th>Status</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['nama_mahasiswa']); ?></td>
                    <td><?= htmlspecialchars($row['nim']); ?></td>
                    <td><?= $row['tanggal_absen']; ?></td>
                    <td>
                        <span class="badge bg-<?=
                            ($row['status'] == 'hadir') ? 'success' :
                            (($row['status'] == 'izin') ? 'warning' : 'danger');
                        ?>">
                            <?= ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="gambar/<?= htmlspecialchars($row['gambar']); ?>" 
                                 class="img-thumbnail" width="80">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data absensi</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
