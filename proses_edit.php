<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$nim = $_POST['nim'];
$tanggal_absen = $_POST['tanggal_absen'];
$status = $_POST['status'];
$gambar = null;

// Handle upload gambar baru (jika ada)
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $target_dir = "gambar/";
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar = basename($_FILES["gambar"]["name"]);
        }
    }
}

// Jika gambar baru tidak diupload, ambil gambar lama
if (!$gambar) {
    $query_old = "SELECT gambar FROM mahasiswa WHERE id = ?";
    $stmt_old = $conn->prepare($query_old);
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    $row_old = $result_old->fetch_assoc();
    $gambar = $row_old['gambar'];
}

$query = "UPDATE mahasiswa SET nama_mahasiswa = ?, nim = ?, tanggal_absen = ?, status = ?, gambar = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssssi", $nama_mahasiswa, $nim, $tanggal_absen, $status, $gambar, $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error: " . $stmt->error;
}
?>