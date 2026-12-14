<?php
ob_start(); // Mulai output buffering untuk menangkap output tak terduga
session_start();
require_once "config/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

// Fungsi untuk mengirim respons JSON
function sendJsonResponse($status, $message, $data = [])
{
    ob_end_clean(); // Bersihkan output buffer sebelum mengirim JSON
    header('Content-Type: application/json');
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}

// Cek apakah permintaan adalah AJAX
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Cek sesi untuk non-AJAX
if (!$isAjax && !isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Jika AJAX dan sesi tidak valid, kembalikan JSON error
if ($isAjax && !isset($_SESSION['user'])) {
    sendJsonResponse('error', 'Sesi tidak valid. Silakan login kembali.');
}

// Inisialisasi variabel
$title = "Input Penilaian";
$headerTitle = "Input Penilaian Pegawai";

// Ambil bulan dan tahun dari GET atau default ke bulan/tahun saat ini
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Validasi periode
if ($bulan < 1 || $bulan > 12 || $tahun < 2000) {
    if ($isAjax) {
        sendJsonResponse('error', 'Periode tidak valid. Bulan harus 1-12 dan tahun >= 2000.');
    } else {
        $bulan = date('n');
        $tahun = date('Y');
    }
}

// Ambil data pegawai dan kriteria
try {
    $pegawai = $pdo->query("SELECT * FROM pegawai")->fetchAll(PDO::FETCH_ASSOC);
    $kriteria = $pdo->query("SELECT * FROM kriteria")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching pegawai/kriteria: " . $e->getMessage());
    if ($isAjax) {
        sendJsonResponse('error', 'Gagal mengambil data: ' . $e->getMessage());
    } else {
        die("Gagal mengambil data: " . $e->getMessage());
    }
}

// Ambil data penilaian untuk bulan dan tahun tertentu
$penilaian = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM penilaian WHERE bulan = ? AND tahun = ?");
    $stmt->execute([$bulan, $tahun]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $penilaian[$row['pegawai_id']][$row['kriteria_id']] = $row['nilai'];
    }
} catch (PDOException $e) {
    error_log("Error fetching penilaian: " . $e->getMessage());
    if ($isAjax) {
        sendJsonResponse('error', 'Gagal mengambil penilaian: ' . $e->getMessage());
    } else {
        die("Gagal mengambil penilaian: " . $e->getMessage());
    }
}

// Proses simpan atau edit penilaian
if ($isAjax && isset($_POST['save'])) {
    try {
        $data = json_decode($_POST['data'], true);
        $bulan = (int)$_POST['bulan'];
        $tahun = (int)$_POST['tahun'];

        if ($bulan < 1 || $bulan > 12 || $tahun < 2000) {
            sendJsonResponse('error', 'Periode tidak valid. Bulan harus 1-12 dan tahun >= 2000.');
        }

        $pdo->beginTransaction();
        foreach ($data as $item) {
            $nilai = (float)$item['nilai'];
            $pegawai_id = (int)$item['pegawai_id'];
            $kriteria_id = (int)$item['kriteria_id'];

            if ($nilai < 0 || $nilai > 100) {
                sendJsonResponse('error', "Nilai untuk kriteria ID {$kriteria_id} harus antara 0 dan 100.");
            }

            // Cek apakah data sudah ada
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM penilaian 
                WHERE pegawai_id = ? AND kriteria_id = ? AND bulan = ? AND tahun = ?
            ");
            $stmt->execute([$pegawai_id, $kriteria_id, $bulan, $tahun]);
            $exists = $stmt->fetchColumn();

            if ($exists) {
                // Update jika sudah ada
                $stmt = $pdo->prepare("
                    UPDATE penilaian 
                    SET nilai = ? 
                    WHERE pegawai_id = ? AND kriteria_id = ? AND bulan = ? AND tahun = ?
                ");
                $stmt->execute([$nilai, $pegawai_id, $kriteria_id, $bulan, $tahun]);
            } else {
                // Insert jika belum ada
                $stmt = $pdo->prepare("
                    INSERT INTO penilaian (pegawai_id, kriteria_id, bulan, tahun, nilai) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$pegawai_id, $kriteria_id, $bulan, $tahun, $nilai]);
            }
        }
        $pdo->commit();
        error_log("Saved penilaian for bulan=$bulan, tahun=$tahun, data: " . json_encode($data));
        sendJsonResponse('success', 'Penilaian berhasil disimpan.');
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error saving penilaian: " . $e->getMessage());
        sendJsonResponse('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("General error saving penilaian: " . $e->getMessage());
        sendJsonResponse('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
    }
}

// Proses hapus semua penilaian untuk periode tertentu
if ($isAjax && isset($_POST['delete_all'])) {
    try {
        $bulan = (int)$_POST['bulan'];
        $tahun = (int)$_POST['tahun'];

        if ($bulan < 1 || $bulan > 12 || $tahun < 2000) {
            sendJsonResponse('error', 'Periode tidak valid. Bulan harus 1-12 dan tahun >= 2000.');
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("DELETE FROM penilaian WHERE bulan = ? AND tahun = ?");
        $stmt->execute([$bulan, $tahun]);
        $affectedRows = $stmt->rowCount();
        $pdo->commit();
        error_log("Deleted all penilaian for bulan=$bulan, tahun=$tahun, affected rows: $affectedRows");
        sendJsonResponse('success', 'Semua penilaian berhasil dihapus.', ['affected_rows' => $affectedRows]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting all penilaian: " . $e->getMessage());
        sendJsonResponse('error', 'Gagal menghapus penilaian: ' . $e->getMessage());
    }
}

// Proses hapus penilaian per pegawai untuk periode tertentu
if ($isAjax && isset($_POST['delete_pegawai'])) {
    try {
        $pegawai_id = (int)$_POST['pegawai_id'];
        $bulan = (int)$_POST['bulan'];
        $tahun = (int)$_POST['tahun'];

        if ($bulan < 1 || $bulan > 12 || $tahun < 2000) {
            sendJsonResponse('error', 'Periode tidak valid. Bulan harus 1-12 dan tahun >= 2000.');
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("DELETE FROM penilaian WHERE pegawai_id = ? AND bulan = ? AND tahun = ?");
        $stmt->execute([$pegawai_id, $bulan, $tahun]);
        $affectedRows = $stmt->rowCount();
        $pdo->commit();
        error_log("Deleted penilaian for pegawai_id=$pegawai_id, bulan=$bulan, tahun=$tahun, affected rows: $affectedRows");
        sendJsonResponse('success', 'Penilaian pegawai berhasil dihapus.', ['affected_rows' => $affectedRows]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting penilaian for pegawai: " . $e->getMessage());
        sendJsonResponse('error', 'Gagal menghapus penilaian: ' . $e->getMessage());
    }
}

// Hanya tampilkan HTML jika bukan permintaan AJAX
if ($isAjax) {
    sendJsonResponse('error', 'Aksi tidak valid.');
}
?>

<main>
    <h2><?php echo htmlspecialchars($headerTitle); ?></h2>

    <!-- Form untuk memilih periode -->
    <div class="periode-selector">
        <form id="periode-form" method="GET">
            <label for="bulan">Bulan:</label>
            <select name="bulan" id="bulan" required>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>" <?php echo $m == $bulan ? 'selected' : ''; ?>>
                        <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
            <label for="tahun">Tahun:</label>
            <select name="tahun" id="tahun" required>
                <?php for ($y = date('Y') - 5; $y <= date('Y') + 5; $y++): ?>
                    <option value="<?php echo $y; ?>" <?php echo $y == $tahun ? 'selected' : ''; ?>>
                        <?php echo $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
            <button type="submit">Tampilkan</button>
        </form>
    </div>

    <!-- Tombol Aksi -->
    <div class="action-buttons">
        <button class="edit-all-button"><i class="fas fa-edit"></i> Edit Semua</button>
        <button class="save-button" disabled><i class="fas fa-save"></i> Simpan Semua</button>
        <button class="delete-all-button"><i class="fas fa-trash"></i> Hapus Semua</button>
    </div>

    <!-- Tabel Penilaian -->
    <?php if (empty($pegawai)): ?>
        <p>Tidak ada data pegawai yang tersedia.</p>
    <?php else: ?>
        <div class="table-container">
            <form id="penilaian-form" method="POST">
                <input type="hidden" name="bulan" value="<?php echo $bulan; ?>">
                <input type="hidden" name="tahun" value="<?php echo $tahun; ?>">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th><?php echo htmlspecialchars($k['nama_kriteria']); ?></th>
                            <?php endforeach; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($pegawai as $p): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($p['nama']); ?></td>
                                <?php foreach ($kriteria as $k): ?>
                                    <td>
                                        <input
                                            type="number"
                                            name="p_<?php echo $p['id']; ?>_<?php echo $k['id']; ?>"
                                            value="<?php echo isset($penilaian[$p['id']][$k['id']]) ? htmlspecialchars($penilaian[$p['id']][$k['id']]) : ''; ?>"
                                            step="0.01"
                                            data-pegawai="<?php echo htmlspecialchars($p['nama']); ?>"
                                            data-kriteria="<?php echo htmlspecialchars($k['nama_kriteria']); ?>"
                                            disabled
                                            required>
                                    </td>
                                <?php endforeach; ?>
                                <td>
                                    <?php if (!isset($penilaian[$p['id']])): ?>
                                        <a href="#" class="add-penilaian"
                                            data-pegawai-id="<?php echo $p['id']; ?>"
                                            data-pegawai-nama="<?php echo addslashes(htmlspecialchars($p['nama'])); ?>"
                                            data-kriteria='<?php
                                                            $kriteria_data = array_map(function ($k) {
                                                                return [
                                                                    'id' => $k['id'],
                                                                    'nama_kriteria' => addslashes(htmlspecialchars($k['nama_kriteria'])),
                                                                    'nilai' => ''
                                                                ];
                                                            }, $kriteria);
                                                            echo json_encode($kriteria_data);
                                                            ?>'>
                                            <i class="fas fa-plus"></i> Tambah
                                        </a>
                                    <?php endif; ?>
                                    <a href="#" class="edit-penilaian"
                                        data-pegawai-id="<?php echo $p['id']; ?>"
                                        data-pegawai-nama="<?php echo addslashes(htmlspecialchars($p['nama'])); ?>"
                                        data-kriteria='<?php
                                                        $kriteria_data = array_map(function ($k) use ($penilaian, $p) {
                                                            return [
                                                                'id' => $k['id'],
                                                                'nama_kriteria' => addslashes(htmlspecialchars($k['nama_kriteria'])),
                                                                'nilai' => isset($penilaian[$p['id']][$k['id']]) ? htmlspecialchars($penilaian[$p['id']][$k['id']]) : ''
                                                            ];
                                                        }, $kriteria);
                                                        echo json_encode($kriteria_data);
                                                        ?>'>
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <?php if (isset($penilaian[$p['id']])): ?>
                                        <a href="#" class="delete-penilaian"
                                            data-pegawai-id="<?php echo $p['id']; ?>"
                                            data-pegawai-nama="<?php echo addslashes(htmlspecialchars($p['nama'])); ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </div>
    <?php endif; ?>
</main>

<?php
require_once "includes/footer.php";
ob_end_flush(); // Lepaskan output buffer untuk HTML
?>
<script defer src="assets/js/penilaian.js"></script>
</body>

</html>