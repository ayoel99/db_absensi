<?php
include 'koneksi.php';

$nama   = $_POST['nama_mahasiswa'];
$nim    = $_POST['nim'];
$tgl    = $_POST['tanggal_absen'];
$status = $_POST['status'];

$gambar = null;

// CEK APAKAH ADA FILE DIUPLOAD
if (!empty($_FILES['gambar']['name'])) {
    $namaFile = time() . '_' . $_FILES['gambar']['name'];
    $tmp      = $_FILES['gambar']['tmp_name'];
    $folder   = 'gambar/';

    // BUAT FOLDER JIKA BELUM ADA
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // PINDAHKAN FILE
    if (move_uploaded_file($tmp, $folder . $namaFile)) {
        $gambar = $namaFile;
    }
}

// SIMPAN KE DATABASE
$query = "INSERT INTO mahasiswa 
          (nama_mahasiswa, nim, tanggal_absen, status, gambar)
          VALUES 
          ('$nama', '$nim', '$tgl', '$status', " . 
          ($gambar ? "'$gambar'" : "NULL") . ")";

mysqli_query($conn, $query);

header("Location: index.php");
exit;
