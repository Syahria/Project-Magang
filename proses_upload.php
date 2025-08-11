<?php
if (isset($_POST['upload'])) {
    $upload_dir = "upload/";
    $file_name = basename($_FILES["file"]["name"]);
    $target_path = $upload_dir . $file_name;
    $file_tmp = $_FILES["file"]["tmp_name"];
    $file_error = $_FILES["file"]["error"];

    // Cek apakah folder upload ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Tangani error upload
    if ($file_error !== 0) {
        echo "Terjadi error saat upload: ";
        switch ($file_error) {
            case 1: echo "Ukuran file melebihi batas di php.ini"; break;
            case 2: echo "Ukuran file melebihi batas di form HTML"; break;
            case 3: echo "File hanya terupload sebagian"; break;
            case 4: echo "Tidak ada file yang diupload"; break;
            default: echo "Kode error: $file_error"; break;
        }
        exit;
    }

    // Pindahkan file dari temp ke folder upload
    if (move_uploaded_file($file_tmp, $target_path)) {
        echo "File berhasil diupload ke <strong>$target_path</strong>.";
    } else {
        echo "Gagal memindahkan file.";
    }
} else {
    echo "Form tidak dikirim dengan benar.";
}
?>
