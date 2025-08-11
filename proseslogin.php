<?php
session_start();
$emailBenar = "admin@mail.com";
$passwordBenar = "admin123";

$email = $_POST['email'];
$password = $_POST['password'];

if ($email === $emailBenar && $password === $passwordBenar) {
    $_SESSION['user'] = $email;
    echo "
    <html>
    <head>
        <link href='https://fonts.googleapis.com/css2?family=Poppins&display=swap' rel='stylesheet'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Login!',
                text: 'Selamat datang di Sistem Informasi Surat',
                confirmButtonText: 'Oke',
                customClass: {
                    popup: 'poppins-font'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'dashboard.php';
                }
            });
        </script>
    </body>
    </html>";
} else {
    echo "
    <html>
    <head>
        <link href='https://fonts.googleapis.com/css2?family=Poppins&display=swap' rel='stylesheet'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: 'Email atau password salah',
                confirmButtonText: 'Coba Lagi',
                customClass: {
                    popup: 'poppins-font'
                }
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>
    </body>
    </html>";
}
?>

<!-- Tambahkan link ke SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
