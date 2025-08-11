<?php include 'components/auth.php'; ?>
<?php include 'components/header.php'; ?>
<?php include 'components/navbar.php'; ?>
<?php include 'components/db.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
   body {
  overflow: hidden;
  }

  .main-layout {
    overflow: hidden;
  }

  .content-layout {
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow: hidden;
  }

  .main-content {
    flex: 1;
    overflow-y: auto;
    background-color: #f5f5f5;
  }

  .content-wrapper {
    padding: 20px 30px;
  }

  .profil-card {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
  }

  .profil-title {
    text-align: center;
    margin-bottom: 20px;
  }

  .profil-title h2 {
    font-size: 24px;
    font-weight: 600;
  }

  .profil-title p {
    font-size: 14px;
    color: #777;
  }

  .profil-content {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
  }

  .profil-left {
    flex: 1;
    min-width: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .profil-right {
    flex: 1;
    min-width: 200px;
  }

  .profil-picture img {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #ddd;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 15px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    font-weight: 500;
    margin-bottom: 8px;
    display: block;
  }

  .form-group input[type="file"],
  .form-group input[type="email"],
  .form-group input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
  }

  .form-group small {
    font-size: 12px;
    color: #888;
  }

  .text-end {
    text-align: right;
  }

  .btn-simpan {
    background-color: #6c63ff;
    color: white;
    padding: 12px 26px;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    transition: 0.3s;
  }

  .btn-simpan:hover {
    background-color: #5246d4;
    cursor: pointer;
  }
</style>

<div class="main-layout">
  <?php include 'components/sidebar.php'; ?>

  <div class="main-content">
    <?php include 'components/navbar.php'; ?>
    <div class="content-wrapper">
      <div class="topbar">
      </div>

      <div class="profil-card">
        <div class="profil-title">
          <h2>Pengaturan Profil</h2>
          <p>Unggah foto profil baru atau ubah informasi akun Anda.</p>
        </div>

        <div class="profil-content">
          <div class="profil-left">
            <div class="profil-picture">
              <img src="assets/user.jpg" alt="Foto Profil" id="preview">
            </div>

            <div class="form-group">
              <label for="foto">Foto Profil</label>
              <input type="file" name="foto" accept="image/*" onchange="previewImage(event)">
            </div>
          </div>

          <div class="profil-right">
            <form method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Alamat Email">
              </div>

              <div class="form-group">
                <label for="password">Kata Sandi Baru</label>
                <input type="password" name="password" placeholder="********">
                <small>Kosongkan jika tidak ingin mengubah password.</small>
              </div>

              <div class="text-end">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
  }
</script>

<?php include 'components/footer.php'; ?>
