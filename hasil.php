<?php
session_start();
include "config/db.php";
include "functions/asw.php";
include "includes/header.php";
include "includes/sidebar.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$title = "Hasil Ranking";
$headerTitle = "Hasil Ranking Pegawai Terbaik";

$hasil = hitungASW($pdo);
?>

<main>
    <h2>Hasil Ranking Pegawai Terbaik</h2>
    <table>
        <tr>
            <th>Ranking</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Skor</th>
        </tr>
        <?php $i = 1; foreach ($hasil as $h): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($h['nama']); ?></td>
                <td><?php echo htmlspecialchars($h['nip']); ?></td>
                <td><?php echo number_format($h['score'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>

<?php include "includes/footer.php"; ?>
</body>
</html>