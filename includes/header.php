<?php
if (!isset($_SESSION)) {
    session_start();
}

// Tangani permintaan detail pegawai terbaik
if (isset($_GET['get_details'])) {
    include "config/db.php";
    $pegawai_id = filter_input(INPUT_GET, 'get_details', FILTER_SANITIZE_NUMBER_INT);

    if (!isset($_SESSION['user'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Sesi tidak valid. Silakan login kembali.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT k.nama_kriteria, COALESCE(n.nilai, '-') AS nilai
            FROM kriteria k
            LEFT JOIN penilaian n ON k.id = n.kriteria_id AND n.pegawai_id = ?
            ORDER BY k.id
        ");
        $stmt->execute([$pegawai_id]);
        $details = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode($details);
    } catch (Exception $e) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Gagal mengambil data: ' . $e->getMessage()]);
    }
    exit;
}

if (!isset($_SESSION['user']) && basename($_SERVER['PHP_SELF']) != 'index.php') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Sistem Penilaian Pegawai'; ?></title>
    <link rel="icon" type="image/x-icon" href="assets/img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/hasil.css">
    <link rel="stylesheet" href="assets/css/penilaian.css">
    <link rel="stylesheet" href="assets/css/kriteria.css">
    <link rel="stylesheet" href="assets/css/pegawai.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <header>
        <div class="hamburger">
            <i class="fas fa-bars"></i>
        </div>
        <div class="sidebar-toggle">
            <i class="fas fa-bars"></i>
            <i class="fas fa-times"></i>
        </div>
        <h1><?php echo $headerTitle ?? 'Sistem Penilaian Pegawai'; ?></h1>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php endif; ?>
    </header>

    <script>
        // Toggle sidebar
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('nav').classList.toggle('hidden-sidebar');
            document.querySelector('main').classList.toggle('hidden-sidebar');
            this.classList.toggle('hidden');
        });

        if (window.innerWidth <= 768) {
            document.querySelector('.hamburger').addEventListener('click', function() {
                document.querySelector('nav').classList.toggle('active');
                document.querySelector('main').classList.toggle('active');
            });
        }

        // ✅ Logout dengan konfirmasi + notifikasi batal
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Konfirmasi Logout',
                        text: 'Apakah Anda yakin ingin keluar dari sistem?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Logout',
                        cancelButtonText: 'Batal',
                        background: '#fdfdfd',
                        color: '#333',
                        customClass: {
                            popup: 'logout-popup'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Logout Berhasil',
                                text: 'Anda telah keluar dari sistem.',
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 1500,
                                willClose: () => {
                                    window.location.href = 'logout.php';
                                }
                            });
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            Swal.fire({
                                toast: true,
                                position: 'bottom-end',
                                icon: 'info',
                                title: 'Logout dibatalkan',
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: true,
                                background: '#fefefe',
                                color: '#333'
                            });
                        }
                    });
                });
            }
        });
    </script>

    <style>
        /* ✨ Styling lembut untuk pop-up logout */
        .logout-popup {
            border-radius: 15px !important;
            padding: 20px !important;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.3s ease-in-out;
        }

        .swal2-confirm,
        .swal2-cancel {
            border-radius: 8px !important;
            padding: 8px 20px !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</body>

</html>