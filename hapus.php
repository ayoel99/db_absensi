<?php
include 'koneksi.php';

$id = $_GET['id'];

// Hapus gambar dari folder jika ada
$query_select = "SELECT gambar FROM mahasiswa WHERE id = ?";
$stmt_select = $conn->prepare($query_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$row = $result->fetch_assoc();

if ($row && $row['gambar']) {
    unlink("gambar/" . $row['gambar']);
}

// Hapus data dari database
$query = "DELETE FROM mahasiswa WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error: " . $stmt->error;
}
?>