<style>
  html, body {
    height: 100%;
    overflow-x: hidden;
  }

  .content {
    margin-top: 20px !important; /* lebih dekat ke navbar */
    margin-left: 200px !important; /* lebih dekat ke sidebar */
    padding: 10px 20px !important;
    width: calc(100% - 250px) !important;
    overflow-x: hidden;
  }

  .topbar {
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .topbar h1 {
    font-size: 22px;
    font-weight: bold;
  }

  /* Cards from bootstrap layout */
  .dashboard-card {
    border-radius: 8px;
    background-color: #ccc;
    color: black;
    padding: 20px;
    text-align: left;
    margin-bottom: 20px;
  }

  .dashboard-card h5 {
    font-weight: bold;
    margin-bottom: 10px;
  }

  .card-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .card-content p {
    font-size: 2rem;
    margin: 0;
    font-weight: bold;
    color: #1a1a1a;
  }

  .card-content i {
    font-size: 2.5rem;
    color: gray;
  }
</style>

<?php include 'components/auth.php'; ?>
<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>
<?php include 'components/db.php'; ?>

<div class="container">
  <?php include 'components/sidebar.php'; ?>

  <div class="content">
    <div class="topbar">
      <h1>HALAMAN DASHBOARD</h1>
    </div>

    <?php
      // Ambil jumlah surat masuk
      $totalMasuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM surat_masuk"))['total'];

      // Ambil jumlah surat keluar
      $totalKeluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM surat_keluar"))['total'];

      // Total semua surat
      $totalSemua = $totalMasuk + $totalKeluar;
    ?>

    <div class="row">
      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Semua Surat</h5>
          <div class="card-content">
            <p><?= $totalSemua ?></p>
            <i class="fas fa-envelope"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Surat Masuk</h5>
          <div class="card-content">
            <p><?= $totalMasuk ?></p>
            <i class="fas fa-envelope-open-text"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Surat Keluar</h5>
          <div class="card-content">
            <p><?= $totalKeluar ?></p>
            <i class="fas fa-paper-plane"></i>
          </div>
        </div>
      </div>
    </div>

<?php include 'components/footer.php'; ?>
