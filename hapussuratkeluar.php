<?php
include 'components/auth.php';
include 'components/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: suratkeluar.php");
    exit;
}

// Ambil file lama (jika ada)
$query = mysqli_query($conn, "SELECT file_surat FROM surat_keluar WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data && $data['file_surat']) {
    @unlink('uploads/' . $data['file_surat']);
}

// Hapus dari database
$hapus = mysqli_query($conn, "DELETE FROM surat_keluar WHERE id = '$id'");

if ($hapus) {
    // Redirect dengan flag sukses hapus
    header("Location: suratkeluar.php?hapus=1");
} else {
    // Gagal hapus
    header("Location: suratkeluar.php?hapus=0");
}
exit;
