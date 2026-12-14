<?php
$current_page = basename($_SERVER['PHP_SELF']); // Dapatkan nama file saat ini
?>

<nav class="sidebar">
    <!-- Logo dan Teks -->
    <div class="sidebar-logo">
        <img src="assets/img/logo.png" alt="Logo DPRD Minahasa">
        <span>DPRD MINAHASA</span>
    </div>
    <ul>
        <li class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        </li>
        <li class="<?= $current_page == 'pegawai.php' ? 'active' : '' ?>">
            <a href="pegawai.php"><i class="fas fa-users"></i> Data Pegawai</a>
        </li>
        <li class="<?= $current_page == 'kriteria.php' ? 'active' : '' ?>">
            <a href="kriteria.php"><i class="fas fa-list"></i> Data Kriteria</a>
        </li>
        <li class="<?= $current_page == 'penilaian.php' ? 'active' : '' ?>">
            <a href="penilaian.php"><i class="fas fa-edit"></i> Input Penilaian</a>
        </li>
        <li class="<?= $current_page == 'hasil.php' ? 'active' : '' ?>">
            <a href="hasil.php"><i class="fas fa-chart-bar"></i> Hasil Ranking</a>
        </li>
    </ul>
</nav>