<style>
   /* Navbar fixed di atas */
  .navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 50px;
    background-color: #ccc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    z-index: 9999;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  
  .profile-img {
    height: 40px !important;
    width: 40px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
  }
</style>
<div class="navbar">
  <div class="title">SISTEM INFORMASI ARSIP SURAT | <strong>BAPPERIDA</strong></div>
  <div class="profile">
    
    <?php
    // Ambil halaman sekarang (misal suratmasuk.php, suratkeluar.php, dashboard.php)
    $currentPage = basename($_SERVER['PHP_SELF']); 

    // Ambil query search yang sudah ada supaya input tetap terisi setelah submit
    $searchQuery = $_GET['search'] ?? '';
    ?>

    <form method="GET" action="<?= $currentPage ?>" class="search-box" role="search" style="display: flex; align-items: center;">
      <i class="fas fa-search"></i>
      <input type="text" name="search" placeholder="Cari sesuatu..." value="<?= htmlspecialchars($searchQuery) ?>"/>
    </form>

    <img src="assets/user.jpg" alt="User" class="profile-img" />
   <!-- <i class="bi bi-person-circle fs-4" style="font-size: 1.5rem;"></i> -->
    <i class="fas fa-bars"></i>
  </div>
</div>
