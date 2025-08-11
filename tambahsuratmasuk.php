<?php include 'components/auth.php'; ?>
<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>
<?php include 'components/db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nomor_surat    = $_POST['nomor_surat'];
  $asal_surat     = $_POST['asal_surat'];
  $tanggal_surat  = $_POST['tanggal_surat'];
  $tanggal_terima = $_POST['tanggal_terima'];
  $perihal        = $_POST['perihal'];
  $diteruskan_ke  = $_POST['diteruskan_ke'];

  $file_name = '';
  if (isset($_FILES['fileSurat']) && $_FILES['fileSurat']['error'] == 0) {
    $file_tmp = $_FILES['fileSurat']['tmp_name'];
    $original_name = $_FILES['fileSurat']['name'];
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if ($file_ext != 'pdf') {
      echo "<script>alert('Hanya file PDF yang diperbolehkan.'); window.location.href='tambahsuratmasuk.php';</script>";
      exit;
    }

    $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $original_name);
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    move_uploaded_file($file_tmp, $target_dir . $file_name);
  }

  $query = "INSERT INTO surat_masuk 
              (nomor_surat, asal_surat, tanggal_surat, tanggal_terima, perihal, diteruskan_ke, file_surat)
            VALUES 
              ('$nomor_surat', '$asal_surat', '$tanggal_surat', '$tanggal_terima', '$perihal', '$diteruskan_ke', '$file_name')";

  if (mysqli_query($conn, $query)) {
   echo "<script>window.location.href='suratmasuk.php?success=add';</script>";
    exit();
  } else {
    echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
  }
}
?>

<style>
  body {
    background-color: #f5f5f5;
  }

  .content {
  margin-left: 230px;
  padding: 0px;
  box-sizing: border-box;
  }

  .topbar {
    position: sticky;
    top: 0;
    background-color: #f5f5f5;
  }
  
  .topbar h1 {
    font-size: 22px;
    font-weight: bold;
    margin: 0;
    padding: 0px 0 0px 0; /* Lebih dekat ke navbar */
    color: #333;
  }

  .btn-input {
    background-color: #ccc;
    border: none;
    color: #000;
    padding: 6px 16px;
    font-size: 14px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    transition: background-color 0.2s ease;
  }
  .btn-input:hover {
    background-color: #d5d5d5;
  }
  .btn-input i {
    margin-right: 6px;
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
  .upload-link {
    font-size: 13px;
    float: right;
    margin-top: -30px;
    margin-bottom: 10px;
  }
  .upload-link a {
    color: #007bff;
    text-decoration: none;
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
    background-color: #28a745;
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
    background-color: #218838;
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
      <h1>SURAT MASUK</h1>
    </div>

    <div class="input-box">
      <a href="suratmasuk.php" class="close-btn">&times;</a>

      <h2>Input Surat Masuk</h2>

      <form action="" method="POST" enctype="multipart/form-data">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" required>

        <label>Asal Surat</label>
        <input type="text" name="asal_surat" required>

        <label>Tanggal Surat</label>
        <input type="date" name="tanggal_surat" required>

        <label>Tanggal Terima</label>
        <input type="date" name="tanggal_terima" required>

        <label>Perihal</label>
        <input type="text" name="perihal" required>

        <label>Diteruskan Ke</label>
        <select name="diteruskan_ke" required>
          <option value="">-- Pilih Bidang --</option>
          <option value="Bidang PSIW">Sekretariat</option>
          <option value="Bidang PSIW">Bidang PSIW</option>
          <option value="Bidang PPM">Bidang PPM</option>
          <option value="Bidang P2EPD">Bidang P2EPD</option>
          <option value="Bidang RIDA">Bidang RIDA</option>
        </select>

        <label>Upload File Surat (PDF)</label>
        <input type="file" name="fileSurat" accept=".pdf">

        <button type="submit" class="btn-submit">Simpan</button>
      </form>
    </div>
  </div>
</div>
