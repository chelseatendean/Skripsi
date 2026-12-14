<?php
session_start();
include "config/db.php";
include "includes/header.php";
include "includes/sidebar.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$title = "Data Kriteria";
$headerTitle = "Data Kriteria Penilaian";

// Tambah Kriteria
if (isset($_POST['add'])) {
    try {
        $nama = $_POST['nama_kriteria'];
        $bobot = $_POST['bobot'];
        $stmt = $pdo->prepare("INSERT INTO kriteria (nama_kriteria, bobot) VALUES (?, ?)");
        $stmt->execute([$nama, $bobot]);
        http_response_code(200);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Error: " . $e->getMessage();
        exit;
    }
}

// Edit Kriteria
if (isset($_POST['edit'])) {
    try {
        $stmt = $pdo->prepare("UPDATE kriteria SET nama_kriteria = ?, bobot = ? WHERE id = ?");
        $stmt->execute([$_POST['nama_kriteria'], $_POST['bobot'], $_POST['id']]);
        http_response_code(200);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Error: " . $e->getMessage();
        exit;
    }
}

// Hapus Kriteria
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM kriteria WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        header("Location: kriteria.php");
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
}

// Ambil semua kriteria
$kriteria = $pdo->query("SELECT * FROM kriteria")->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h2>Data Kriteria Penilaian</h2>

    <!-- Tombol Tambah Kriteria -->
    <button class="add-button"><i class="fas fa-plus"></i> Tambah Kriteria</button>

    <!-- Tabel Data Kriteria -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama Kriteria</th>
            <th>Bobot</th>
            <th>Aksi</th>
        </tr>
        <?php $i = 1;
        foreach ($kriteria as $k): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
                <td><?php echo htmlspecialchars($k['bobot']); ?></td>
                <td>
                    <a href="#" onclick="showEditKriteria(<?php echo $k['id']; ?>, '<?php echo addslashes(htmlspecialchars($k['nama_kriteria'])); ?>', '<?php echo htmlspecialchars($k['bobot']); ?>')"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="delete" onclick="confirmDelete(event, <?php echo $k['id']; ?>)"><i class="fas fa-trash"></i> Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>

<?php include "includes/footer.php"; ?>
<script src="assets/js/kriteria.js"></script>
</body>

</html>