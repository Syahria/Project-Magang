<?php include 'components/auth.php'; ?>
<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>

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
    position: sticky;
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

  .btn-download {
    background-color: #ccc;
    border: none;
    color: #000;
    padding: 10px 16px;
    font-size: 14px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-decoration: none;
    margin-bottom: 10px;
    transition: background-color 0.2s ease;
  }

  .btn-download:hover {
    background-color: #d5d5d5;
  }

  .btn-download i {
    margin-left: 10px;
  }

  .topbar h1 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
  }
</style>

<div class="main-layout" style="display: flex; min-height: 100vh;">
  <?php include 'components/sidebar.php'; ?>

  <div class="main-content" style="flex: 1; background-color: #f5f5f5;">
    <div class="content-wrapper" style="padding: 20px 0px;">
      <div class="topbar" style="margin-bottom: 5px;">
        <h1>TEMPLATE SURAT</h1>
      </div>

      <!-- Daftar Template Surat -->
      <a href="download/undangan_kop_sekda.docx" class="btn-download" download>
        Template Surat Undangan (KOP SEKDA)
        <i class="fas fa-download"></i>
      </a>
      <a href="#" class="btn-download" download>
        Template Surat Undangan (KOP BAPPERIDA)
        <i class="fas fa-download"></i>
      </a>
      <a href="#" class="btn-download" download>
        Template Surat Balasan (KOP SEKDA)
        <i class="fas fa-download"></i>
      </a>
      <a href="#" class="btn-download" download>
        Template Surat Balasan (KOP BAPPERIDA)
        <i class="fas fa-download"></i>
      </a>

    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>
