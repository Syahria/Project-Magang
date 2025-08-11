<?php
include 'components/auth.php';
include 'components/db.php';

if (!isset($_GET['id'])) {
    header('Location: suratmasuk.php?hapus=0');
    exit();
}

$id = intval($_GET['id']);

// Ambil data file dulu untuk dihapus
$queryFile = "SELECT file_surat FROM surat_masuk WHERE id = $id LIMIT 1";
$resultFile = mysqli_query($conn, $queryFile);

if ($resultFile && mysqli_num_rows($resultFile) > 0) {
    $data = mysqli_fetch_assoc($resultFile);
    $fileSurat = $data['file_surat'];

    // Hapus file fisik kalau ada
    if ($fileSurat && file_exists('uploads/' . $fileSurat)) {
        unlink('uploads/' . $fileSurat);
    }
} else {
    // Data tidak ditemukan, redirect dengan gagal
    header('Location: suratmasuk.php?hapus=0');
    exit();
}

// Hapus data dari database
$queryDelete = "DELETE FROM surat_masuk WHERE id = $id";

if (mysqli_query($conn, $queryDelete)) {
    header('Location: suratmasuk.php?hapus=1');
    exit();
} else {
    header('Location: suratmasuk.php?hapus=0');
    exit();
}
