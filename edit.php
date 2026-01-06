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
    <title>Edit Absensi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Absensi Mahasiswa</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1 class="mb-4">Edit Absensi Mahasiswa</h1>
        <form action="proses_edit.php" method="post" enctype="multipart/form-data" class="border p-4 rounded shadow">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="mb-3">
                <label for="nama_mahasiswa" class="form-label">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="nama_mahasiswa" name="nama_mahasiswa" value="<?php echo $row['nama_mahasiswa']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" value="<?php echo $row['nim']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_absen" class="form-label">Tanggal Absen</label>
                <input type="date" class="form-control" id="tanggal_absen" name="tanggal_absen" value="<?php echo $row['tanggal_absen']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="hadir" <?php if ($row['status'] == 'hadir') echo 'selected'; ?>>Hadir</option>
                    <option value="tidak hadir" <?php if ($row['status'] == 'tidak hadir') echo 'selected'; ?>>Tidak Hadir</option>
                    <option value="izin" <?php if ($row['status'] == 'izin') echo 'selected'; ?>>Izin</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar (Opsional, biarkan kosong jika tidak ingin ganti)</label>
                <input type="file" class="form-control" id="gambar" name="gambar">
                <?php if ($row['gambar']): ?>
                    <p class="mt-2">Gambar saat ini: <img src="gambar/<?php echo $row['gambar']; ?>" class="img-thumbnail" width="100"></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>