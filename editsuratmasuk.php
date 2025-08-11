<?php
include 'components/auth.php';
include 'components/header.php';
include 'components/navbar.php';
include 'components/db.php';

if (!isset($_GET['id'])) {
  echo "<script>alert('ID tidak ditemukan.'); window.location.href='suratmasuk.php';</script>";
  exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM surat_masuk WHERE id = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "<script>alert('Data tidak ditemukan.'); window.location.href='suratmasuk.php';</script>";
  exit;
} 

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nomor_surat    = $_POST['nomor_surat'];
  $asal_surat     = $_POST['asal_surat'];
  $tanggal_surat  = $_POST['tanggal_surat'];
  $tanggal_terima = $_POST['tanggal_terima'];
  $perihal        = $_POST['perihal'];
  $diteruskan_ke  = $_POST['diteruskan_ke'];

  $file_name = $data['file_surat']; // default jika tidak diubah

  if (isset($_FILES['fileSurat']) && $_FILES['fileSurat']['error'] == 0) {
    $file_tmp = $_FILES['fileSurat']['tmp_name'];
    $original_name = $_FILES['fileSurat']['name'];
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if ($file_ext != 'pdf') {
      echo "<script>alert('Hanya file PDF yang diperbolehkan.');</script>";
    } else {
      $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $original_name);
      $target_dir = "uploads/";
      if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
      move_uploaded_file($file_tmp, $target_dir . $file_name);
    }
  }

  $update = "UPDATE surat_masuk SET 
              nomor_surat = '$nomor_surat',
              asal_surat = '$asal_surat',
              tanggal_surat = '$tanggal_surat',
              tanggal_terima = '$tanggal_terima',
              perihal = '$perihal',
              diteruskan_ke = '$diteruskan_ke',
              file_surat = '$file_name'
            WHERE id = $id";

  if (mysqli_query($conn, $update)) {
    echo "<script>window.location.href='suratmasuk.php?success=update';</script>";
    exit();
  } else {
    echo "<script>alert('Gagal mengupdate data: " . mysqli_error($conn) . "');</script>";
  }
}
?>

<style>
  .content {
    margin-left: 230px;
    padding: 0px 0px;
    box-sizing: border-box;
  }

  .topbar {
    position: sticky;
    top: 0;
  }

  .topbar h1 {
    font-size: 22px;
    font-weight: bold;
    margin: 0;
    padding: 0px 0 0px 0; /* Lebih dekat ke navbar */
    color: #333;
  }
  
  .input-box {
    background-color: #fff;
    margin: 40px auto;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 500px;
    position: relative;
  }

  .input-box h2 {
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: bold;
    text-align: left;
  }

  .input-box label {
    display: block;
    margin-top: 12px;
    font-size: 14px;
    font-weight: 500;
  }

  .input-box input, .input-box select {
    width: 100%;
    padding: 8px 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
  }

  .btn-submit {
    background-color: #f39c12;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    font-size: 14px;
    margin-top: 20px;
    border-radius: 8px;
    cursor: pointer;
  }

  .btn-submit:hover {
    background-color: #e69500;
  }

  .close-btn {
    position: absolute;
    top: 12px;
    right: 16px;
    font-size: 20px;
    color: #666;
    text-decoration: none;
  }

  .close-btn:hover {
    color: #000;
  }
</style>

<div class="container">
  <?php include 'components/sidebar.php'; ?>

  <div class="content">
    <div class="topbar">
      <h1>Surat Masuk</h1>
    </div>

    <div class="input-box">
      <a href="suratmasuk.php" class="close-btn">&times;</a>

      <h2>Edit Surat Masuk</h2>

      <form action="" method="POST" enctype="multipart/form-data">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" required value="<?= $data['nomor_surat']; ?>">

        <label>Asal Surat</label>
        <input type="text" name="asal_surat" required value="<?= $data['asal_surat']; ?>">

        <label>Tanggal Surat</label>
        <input type="date" name="tanggal_surat" required value="<?= $data['tanggal_surat']; ?>">

        <label>Tanggal Terima</label>
        <input type="date" name="tanggal_terima" required value="<?= $data['tanggal_terima']; ?>">

        <label>Perihal</label>
        <input type="text" name="perihal" required value="<?= $data['perihal']; ?>">

        <label>Diteruskan Ke</label>
        <select name="diteruskan_ke" required>
          <option value="">-- Pilih Bidang --</option>
           <option value="Sekretariat" <?= $data['diteruskan_ke'] == 'Sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
          <option value="Bidang PSIW" <?= $data['diteruskan_ke'] == 'Bidang PSIW' ? 'selected' : '' ?>>Bidang PSIW</option>
          <option value="Bidang PPM" <?= $data['diteruskan_ke'] == 'Bidang PPM' ? 'selected' : '' ?>>Bidang PPM</option>
          <option value="Bidang P2EPD" <?= $data['diteruskan_ke'] == 'Bidang P2EPD' ? 'selected' : '' ?>>Bidang P2EPD</option>
          <option value="Bidang RIDA" <?= $data['diteruskan_ke'] == 'Bidang RIDA' ? 'selected' : '' ?>>Bidang RIDA</option>
        </select>

        <label>Upload File Surat (PDF)</label>
        <input type="file" name="fileSurat" accept=".pdf">
        <?php if ($data['file_surat']): ?>
          <small>File saat ini: <a href="uploads/<?= $data['file_surat']; ?>" target="_blank">Lihat File</a></small>
        <?php endif; ?>

        <button type="submit" class="btn-submit">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
