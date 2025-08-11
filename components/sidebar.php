<?php
  $currentPage = basename($_SERVER['PHP_SELF']); 
?>

<style>
  /* Sidebar fixed kiri */
  .sidebar {
    position: fixed;
    top: 50px; /* di bawah navbar */
    left: 0;
    height: calc(100vh - 50px); /* tinggi layar minus navbar */
    width: 270px;
    background-color: #333;
    color: white;
    padding: 20px;
    padding-bottom: 80px; /* Tambahan agar konten bawah bisa tampil penuh */
    overflow-y: auto;
    z-index: 1000;
  }

  .sidebar ul li.menu-label {
  margin-top: 20px;
  font-weight: bold;
  cursor: default;
  pointer-events: none;
  background: none !important;
  box-shadow: none !important;
}

.sidebar ul li.menu-label:hover {
  background: none !important;
}
</style>

<div class="sidebar" style="height: 100vh; overflow-y: auto;">
  <div class="logo">
    <img src="assets/logo.png" alt="Logo" />
    <span class="logo-text">BAPPERIDA</span>
  </div>

  <ul>
    <li class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-chart-line"></i>
      <a href="dashboard.php">Halaman Dashboard</a>
    </li>

    <li class="menu-label">JENIS SURAT</li>
    <li class="<?= $currentPage == 'suratmasuk.php' ? 'active' : '' ?>">
      <i class="fas fa-envelope-open-text"></i>
      <a href="suratmasuk.php">Surat Masuk</a>
    </li> 
    <li class="<?= $currentPage == 'suratkeluar.php' ? 'active' : '' ?>">
      <i class="fas fa-paper-plane"></i>
      <a href="suratkeluar.php">Surat Keluar</a>
    </li>
    <li class="<?= $currentPage == 'templatesurat.php' ? 'active' : '' ?>">
      <i class="fas fa-file-alt"></i>
      <a href="templatesurat.php">Template Surat</a>
    </li>

    <li class="menu-label">KATEGORI BIDANG</li>
    <li><i class="fas fa-archive"></i> <a href="#">Sekretariat</a></li>
    <li><i class="fas fa-network-wired"></i> <a href="#">Bidang PSIW</a></li>
    <li><i class="fas fa-project-diagram"></i> <a href="#">Bidang PPM</a></li>
    <li><i class="fas fa-chart-pie"></i> <a href="#">Bidang P2EPD</a></li>
    <li><i class="fas fa-lightbulb"></i> <a href="#">Bidang RIDA</a></li>

    <li class="menu-label">PENGATURAN</li>
    <li><i class="fas fa-user-cog"></i> <a href="pengaturanprofil.php">Pengaturan Profile</a></li>
    <li>
      <i class="fas fa-sign-out-alt"></i>
      <a href="#" onclick="konfirmasiLogout(event)">Logout</a>
    </li>
  </ul>
</div>

<script>
function konfirmasiLogout(event) {
  event.preventDefault();

  Swal.fire({
    title: 'Yakin ingin logout?',
    text: "Anda akan diarahkan ke halaman login.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#aaa',
    confirmButtonText: 'Ya, Logout',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      // arahkan ke logout.php atau langsung ke index.php
      window.location.href = "index.php"; // atau "index.php" kalau kamu langsung ke login
    }
  })
}
</script>

