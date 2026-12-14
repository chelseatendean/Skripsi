<?php
session_start();
include "config/db.php";

// Jika user sudah login, langsung ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

// Proses login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['login_success'] = "Selamat datang, {$user['username']}!";
        header("Location: dashboard.php");
        exit;
    } else {
        $_SESSION['login_error'] = "Username atau password salah!";
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | SPPT DPRD MINAHASA</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="logo-section">
                <img src="assets/img/logo.png" alt="Logo DPRD" class="logo">
                <h1>SPPT DPRD MINAHASA</h1>
                <p>Sistem Penilaian Pegawai Terbaik</p>
            </div>
            <form method="POST" id="loginForm">
                <input type="text" name="username" placeholder="Masukkan Username">
                <input type="password" name="password" placeholder="Masukkan Password">
                <button type="submit" name="login">Masuk</button>
            </form>
        </div>
    </div>

    <script>
        // Validasi input kosong
        document.querySelector("#loginForm").addEventListener("submit", function(e) {
            let username = document.querySelector('input[name="username"]').value.trim();
            let password = document.querySelector('input[name="password"]').value.trim();

            if (username === "" || password === "") {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Username dan password wajib diisi!'
                });
            }
        });
    </script>

    <?php if (isset($_SESSION['login_error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: '<?php echo $_SESSION['login_error']; ?>'
            });
        </script>
    <?php unset($_SESSION['login_error']);
    endif; ?>
</body>

</html>