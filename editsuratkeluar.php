<?php 
include 'components/auth.php'; 
include 'components/header.php'; 
include 'components/navbar.php'; 
include 'components/db.php'; 

// Ambil id dari GET
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: suratkeluar.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Proses update data
    $nomor_surat   = $_POST['nomor_surat'] ?? '';
    $pengirim      = $_POST['pengirim'] ?? '';
    $tanggal_keluar= $_POST['tanggal_keluar'] ?? '';
    $tanggal_acara = $_POST['tanggal_acara'] ?? '';
    $perihal       = $_POST['perihal'] ?? '';
    $penerima      = $_POST['penerima'] ?? '';

    // Validasi sederhana
    if (!$nomor_surat || !$pengirim || !$tanggal_keluar || !$tanggal_acara || !$perihal || !$penerima) {
        $msg = urlencode("Semua field harus diisi!");
        header("Location: editsuratkeluar.php?id=$id&error=1&msg=$msg");
        exit;
    }

    // Proses file upload jika ada file baru
    $file_surat = null;
    if (isset($_FILES['fileSurat']) && $_FILES['fileSurat']['error'] == UPLOAD_ERR_OK) {
        $allowed = ['pdf'];
        $filename = $_FILES['fileSurat']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $msg = urlencode("File harus berformat PDF.");
            header("Location: editsuratkeluar.php?id=$id&error=1&msg=$msg");
            exit;
        }

        $newFileName = uniqid('surat_') . '.' . $ext;
        $targetDir = "uploads/";
        if (!move_uploaded_file($_FILES['fileSurat']['tmp_name'], $targetDir . $newFileName)) {
            $msg = urlencode("Gagal mengupload file.");
            header("Location: editsuratkeluar.php?id=$id&error=1&msg=$msg");
            exit;
        }

        // Hapus file lama kalau ada
        $oldFileQuery = mysqli_query($conn, "SELECT file_surat FROM surat_keluar WHERE id = '$id'");
        $oldFileRow = mysqli_fetch_assoc($oldFileQuery);
        if ($oldFileRow && $oldFileRow['file_surat']) {
            @unlink($targetDir . $oldFileRow['file_surat']);
        }

        $file_surat = $newFileName;
    }

    // Query update data
    if ($file_surat) {
        $sql = "UPDATE surat_keluar SET 
            nomor_surat = '".mysqli_real_escape_string($conn, $nomor_surat)."',
            pengirim = '".mysqli_real_escape_string($conn, $pengirim)."',
            tanggal_keluar = '".mysqli_real_escape_string($conn, $tanggal_keluar)."',
            tanggal_acara = '".mysqli_real_escape_string($conn, $tanggal_acara)."',
            perihal = '".mysqli_real_escape_string($conn, $perihal)."',
            penerima = '".mysqli_real_escape_string($conn, $penerima)."',
            file_surat = '".mysqli_real_escape_string($conn, $file_surat)."'
            WHERE id = '$id'";
    } else {
        $sql = "UPDATE surat_keluar SET 
            nomor_surat = '".mysqli_real_escape_string($conn, $nomor_surat)."',
            pengirim = '".mysqli_real_escape_string($conn, $pengirim)."',
            tanggal_keluar = '".mysqli_real_escape_string($conn, $tanggal_keluar)."',
            tanggal_acara = '".mysqli_real_escape_string($conn, $tanggal_acara)."',
            perihal = '".mysqli_real_escape_string($conn, $perihal)."',
            penerima = '".mysqli_real_escape_string($conn, $penerima)."'
            WHERE id = '$id'";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: editsuratkeluar.php?id=$id&success=1");
        exit;
    } else {
        $msg = urlencode("Gagal memperbarui data: " . mysqli_error($conn));
        header("Location: editsuratkeluar.php?id=$id&error=1&msg=$msg");
        exit;
    }
}

// Kalau bukan POST, tampilkan form dengan data lama
$query = mysqli_query($conn, "SELECT * FROM surat_keluar WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    header("Location: suratkeluar.php");
    exit;
}
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  /* ... pakai style yang sama seperti contoh sebelumnya ... */
  body { background-color: #f5f5f5; }
  .btn-input { background-color: #ccc; border: none; color: #000; padding: 6px 16px; font-size: 14px; border-radius: 8px; display: inline-flex; align-items: center; text-decoration: none; transition: background-color 0.2s ease; }
  .btn-input:hover { background-color: #d5d5d5; }
  .btn-input i { margin-right: 6px; }
  .input-box { background-color: #fff; margin: 40px auto; padding: 25px 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%; max-width: 500px; position: relative; }
  .input-box h2 { margin-bottom: 20px; font-size: 18px; font-weight: bold; text-align: left; }
  .upload-link { font-size: 13px; float: right; margin-top: -30px; margin-bottom: 10px; }
  .upload-link a { color: #007bff; text-decoration: none; }
  .input-box label { display: block; margin-top: 12px; font-size: 14px; font-weight: 500; }
  .input-box input { width: 100%; padding: 8px 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; }
  .btn-submit { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; font-size: 14px; margin-top: 20px; border-radius: 8px; cursor: pointer; }
  .btn-submit:hover { background-color: #218838; }
  .close-btn { position: absolute; top: 12px; right: 16px; font-size: 20px; color: #666; text-decoration: none; }
  .close-btn:hover { color: #000; }

  .content {
    margin-left: 230px;
    padding: 0px 0px;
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

</style>

<div class="container">
  <?php include 'components/sidebar.php'; ?>

  <div class="content">
    <div class="topbar">
      <h1>SURAT KELUAR</h1>
    </div>

    <div class="input-box">
      <a href="suratkeluar.php" class="close-btn">&times;</a>

      <h2>Edit Surat Keluar</h2>

      <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
      <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data surat keluar berhasil diperbarui.',
            confirmButtonText: 'Oke'
            }).then(() => {
            window.location.href = 'suratkeluar.php';
            });
        });
        </script>
        <?php endif; ?>

      <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: decodeURIComponent("<?php echo $_GET['msg']; ?>"),
            confirmButtonText: 'Oke'
          });
        });
      </script>
      <?php endif; ?>
      
      <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" value="<?= htmlspecialchars($data['nomor_surat']) ?>" required>

        <label>Pengirim</label>
        <input type="text" name="pengirim" value="<?= htmlspecialchars($data['pengirim']) ?>" required>

        <label>Tanggal Keluar</label>
        <input type="date" name="tanggal_keluar" value="<?= htmlspecialchars($data['tanggal_keluar']) ?>" required>

        <label>Tanggal Acara</label>
        <input type="date" name="tanggal_acara" value="<?= htmlspecialchars($data['tanggal_acara']) ?>" required>

        <label>Perihal Surat</label>
        <input type="text" name="perihal" value="<?= htmlspecialchars($data['perihal']) ?>" required>

        <label>Penerima</label>
        <input type="text" name="penerima" value="<?= htmlspecialchars($data['penerima']) ?>" required>

        <label>Upload File Surat (PDF)</label>
        <?php if ($data['file_surat']): ?>
          <div class="upload-link">
            File saat ini: <a href="uploads/<?= htmlspecialchars($data['file_surat']) ?>" target="_blank">Lihat</a>
          </div>
        <?php endif; ?>
        <input type="file" name="fileSurat" accept=".pdf">
        <button type="submit" class="btn-submit">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
