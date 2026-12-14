<?php
session_start();
include "config/db.php";
include "includes/header.php";
include "includes/sidebar.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$title = "Data Pegawai";
$headerTitle = "Data Pegawai";

// Tambah Pegawai
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO pegawai (nama, nip, jabatan) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nama'], $_POST['nip'], $_POST['jabatan']]);
    exit; // Keluar setelah POST untuk SweetAlert2 di JavaScript
}

// Edit Pegawai
if (isset($_POST['edit'])) {
    $stmt = $pdo->prepare("UPDATE pegawai SET nama = ?, nip = ?, jabatan = ? WHERE id = ?");
    $stmt->execute([$_POST['nama'], $_POST['nip'], $_POST['jabatan'], $_POST['id']]);
    exit; // Keluar setelah POST untuk SweetAlert2 di JavaScript
}

// Hapus Pegawai
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: pegawai.php");
    exit;
}

$pegawai = $pdo->query("SELECT * FROM pegawai")->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h2>Data Pegawai</h2>

    <!-- Tombol Tambah Pegawai -->
    <button class="add-button"><i class="fas fa-plus"></i> Tambah Pegawai</button>

    <!-- Tabel Data Pegawai -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
        <?php $i = 1;
        foreach ($pegawai as $p): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($p['nama']); ?></td>
                <td><?php echo htmlspecialchars($p['nip']); ?></td>
                <td><?php echo htmlspecialchars($p['jabatan']); ?></td>
                <td>
                    <a href="#" onclick="showEditPegawai(<?php echo $p['id']; ?>, '<?php echo addslashes(htmlspecialchars($p['nama'])); ?>', '<?php echo addslashes(htmlspecialchars($p['nip'])); ?>', '<?php echo addslashes(htmlspecialchars($p['jabatan'])); ?>')"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="delete" onclick="confirmDelete(event, <?php echo $p['id']; ?>)"><i class="fas fa-trash"></i> Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>
<script src="assets/js/pegawai.js"></script>
<?php include "includes/footer.php"; ?>
</body>

</html>