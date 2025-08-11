<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Sistem Informasi Surat</title>

  <!-- Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      background-color: #ffffff;
    }

    .title {
      font-weight: bold;
      font-size: 22px;
      margin-bottom: 10px;
      text-align: center;
    }

    .login-container {
      text-align: center;
    }

    .login-box {
      margin-top: 20px;
      width: 270px;
      margin-left: auto;
      margin-right: auto;
    }

    .login-box input[type="email"],
    .password-wrapper input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    .password-wrapper {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #888;
      font-size: 18px;
    }

    .forgot {
      text-align: right;
      font-size: 12px;
      margin-top: -5px;
      margin-bottom: 10px;
    }

    .forgot a {
      color: #0044cc;
      text-decoration: none;
    }

    .login-box button {
      width: 100%;
      padding: 10px;
      border: none;
      background-color: #ccc;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      font-family: 'Poppins', sans-serif;
    }

    .login-box button:hover {
      background-color: #aaa;
    }

    .illustration {
      margin: 20px 0;
    }

    .illustration img {
      width: 250px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="title">SISTEM INFORMASI <strong>SURAT</strong></div>

    <div class="illustration">
      <img src="assets/login1.jpeg" alt="Login Illustration" />
    </div>

    <form class="login-box" action="proseslogin.php" method="post">
      <input type="email" name="email" placeholder="Email" required />

      <div class="password-wrapper">
        <input type="password" name="password" id="password" placeholder="Password" required />
        <i class="bi bi-eye toggle-password" onclick="togglePassword(this)"></i>
      </div>

      <div class="forgot"><a href="#">Lupa Password?</a></div>
      <button type="submit">Login</button>
    </form>
  </div>

  <script>
    function togglePassword(icon) {
      const passwordInput = document.getElementById("password");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      } else {
        passwordInput.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      }
    }
  </script>
</body>
</html>
