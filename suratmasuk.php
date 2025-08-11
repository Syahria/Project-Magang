<?php 
include 'components/auth.php'; 
include 'components/header.php'; 
include 'components/navbar.php'; 
include 'components/db.php'; 
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  body {
  overflow: hidden;
  }

  .main-layout {
    overflow: hidden;
  }

  /* Content */
  .main-content {
  margin-left: 270px;
  padding: 20px 30px;
  background-color: #f5f5f5;
  height: calc(100vh - 50px);
  overflow-y: auto;
  }

  .topbar {
    top: 0;
    background-color: #f5f5f5;
  }

  .topbar h1 {
    font-size: 22px;
    font-weight: bold;
    margin: 0;
    padding: 0px 0 15px 0; /* Lebih dekat ke navbar */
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

  table {
    border-collapse: collapse;
    width: 100%;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  }

  table th, table td {
    text-align: left !important;
    vertical-align: middle;
    padding: 10px 12px;
    border: 1px solid #ddd;
    font-size: 14px;
  }

  table th {
    background-color: #ccc;
    font-weight: bold;
  }

  .btn-aksi {
    text-decoration: none;
    padding: 4px 10px;
    margin: 2px;
    border-radius: 4px;
    font-size: 12px;
    color: white;
    display: inline-block;
  }

  .btn-aksi.lihat { background-color: #3498db; }
  .btn-aksi.edit  { background-color: #f39c12; }
  .btn-aksi.hapus { background-color: #e74c3c; }

  tbody td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
  }
</style>

<div class="main-layout" style="display: flex; min-height: 100vh;">
  <?php include 'components/sidebar.php'; ?>

  <?php if (isset($_GET['success'])): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        let message = "";
        if ("<?= $_GET['success'] ?>" === "add") {
          message = 'Surat masuk berhasil ditambahkan.';
        } else if ("<?= $_GET['success'] ?>" === "update") {
          message = 'Surat masuk berhasil diupdate.';
        }
        Swal.fire({
          icon: 'success',
          title: 'Berhasil!',
          text: message,
          confirmButtonText: 'Oke',
          showConfirmButton: true
        });
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: decodeURIComponent("<?= $_GET['msg']; ?>"),
          confirmButtonText: 'Oke',
          showConfirmButton: true
        });
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['hapus'])): ?>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: <?= $_GET['hapus'] == 1 ? "'success'" : "'error'" ?>,
          title: <?= $_GET['hapus'] == 1 ? "'Berhasil!'" : "'Gagal!'" ?>,
          text: <?= $_GET['hapus'] == 1 ? "'Data berhasil dihapus.'" : "'Gagal menghapus data.'" ?>,
          confirmButtonText: 'Oke'
        });
      });
    </script>
  <?php endif; ?>

  <div class="main-content" style="flex: 1; background-color: #f5f5f5;">
    <div class="content-wrapper" style="padding: 20px 0px;">
      <div class="topbar" style="margin-bottom: 5px;">
        <h1 style="margin: 0;">SURAT MASUK</h1>
      </div>

      <div style="margin: 10px 0px;">
        <a href="tambahsuratmasuk.php" class="btn-input">
          <i class="fas fa-plus"></i> Input
        </a>
      </div>

      <?php
      $search = $_GET['search'] ?? '';
      $search = mysqli_real_escape_string($conn, $search);

      if ($search != '') {
          $sql = "SELECT * FROM surat_masuk WHERE 
                  nomor_surat LIKE '%$search%' OR 
                  asal_surat LIKE '%$search%' OR 
                  perihal LIKE '%$search%' OR 
                  diteruskan_ke LIKE '%$search%' 
                  ORDER BY created_at DESC";
      } else {
          $sql = "SELECT * FROM surat_masuk ORDER BY created_at DESC";
      }

      $result = mysqli_query($conn, $sql);
      ?>

      <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>No</th>
            <th>No Surat</th>
            <th>Asal Surat</th>
            <th>Tgl Surat</th>
            <th>Tgl Terima</th>
            <th>Perihal</th>
            <th>Diteruskan ke</th>
            <th>File</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$no}</td>
                      <td>{$row['nomor_surat']}</td>
                      <td>{$row['asal_surat']}</td>
                      <td>" . date('d-m-Y', strtotime($row['tanggal_surat'])) . "</td>
                      <td>" . date('d-m-Y', strtotime($row['tanggal_terima'])) . "</td>
                      <td>{$row['perihal']}</td>
                      <td>{$row['diteruskan_ke']}</td>
                      <td>";
                      if ($row['file_surat']) {
                        echo "<a href='uploads/{$row['file_surat']}' target='_blank' class='btn-aksi lihat'>Lihat</a>";
                      } else {
                        echo "-";
                      }
              echo    "</td>
                      <td>
                        <a href='editsuratmasuk.php?id={$row['id']}' class='btn-aksi edit' title='Edit'>
                          <i class='bi bi-pencil-square'></i>
                        </a>
                        <a href='#' class='btn-aksi hapus btn-hapus' title='Hapus' data-id='{$row['id']}'>
                          <i class='bi bi-trash'></i>
                        </a>
                      </td>
                    </tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='9'>Tidak ada data ditemukan</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const id = this.getAttribute('data-id');
      Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then(result => {
        if (result.isConfirmed) {
          window.location.href = `hapussuratmasuk.php?id=${id}`;
        }
      });
    });
  });
</script>
