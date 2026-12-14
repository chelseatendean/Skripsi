<?php
ob_start(); // Mulai output buffering untuk mencegah output tak terduga
session_start();
require_once "config/db.php";

// Cek apakah permintaan adalah AJAX
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Fungsi untuk mengirim respons JSON
function sendJsonResponse($status, $message, $data = [])
{
    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}

// Cek sesi untuk non-AJAX
if (!$isAjax && !isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Jika AJAX dan sesi tidak valid
if ($isAjax && !isset($_SESSION['user'])) {
    sendJsonResponse('error', 'Sesi tidak valid. Silakan login kembali.');
}

// Tangani permintaan AJAX untuk detail pegawai terbaik
if ($isAjax && isset($_GET['get_details'])) {
    try {
        $pegawai_id = (int)$_GET['get_details'];
        $stmt = $pdo->prepare("
            SELECT k.nama_kriteria, n.nilai
            FROM penilaian n
            JOIN kriteria k ON n.kriteria_id = k.id
            WHERE n.pegawai_id = ?
        ");
        $stmt->execute([$pegawai_id]);
        $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
        sendJsonResponse('success', 'Detail penilaian ditemukan.', $details);
    } catch (PDOException $e) {
        error_log("Error fetching details for pegawai_id=$pegawai_id: " . $e->getMessage());
        sendJsonResponse('error', 'Gagal mengambil detail penilaian: ' . $e->getMessage());
    }
}

$title = "Dashboard";
$headerTitle = "Dashboard Admin";
require_once "includes/header.php";
require_once "includes/sidebar.php";

// Hitung total data dari database
try {
    $totalPegawai = $pdo->query("SELECT COUNT(*) FROM pegawai")->fetchColumn();
    $totalKriteria = $pdo->query("SELECT COUNT(*) FROM kriteria")->fetchColumn();
    $totalPenilaian = $pdo->query("SELECT COUNT(DISTINCT pegawai_id) FROM penilaian")->fetchColumn();
    $totalNilai = $pdo->query("SELECT COUNT(*) FROM penilaian")->fetchColumn();

    // Ambil pegawai terbaik
    $bestPegawai = $pdo->query("
        SELECT p.id, p.nama, p.nip, p.jabatan, COALESCE(AVG(n.nilai), 0) AS rata
        FROM pegawai p
        LEFT JOIN penilaian n ON p.id = n.pegawai_id
        GROUP BY p.id, p.nama, p.nip, p.jabatan
        ORDER BY rata DESC
        LIMIT 1
    ")->fetch(PDO::FETCH_ASSOC);

    // Ambil data nilai rata-rata 3 pegawai teratas untuk grafik
    $dataChart = $pdo->query("
        SELECT p.nama, COALESCE(AVG(n.nilai), 0) AS rata
        FROM pegawai p
        LEFT JOIN penilaian n ON p.id = n.pegawai_id
        GROUP BY p.id, p.nama
        ORDER BY rata DESC
        LIMIT 3
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Data chart
    $labels = array_column($dataChart, 'nama');
    $data = array_column($dataChart, 'rata');
} catch (PDOException $e) {
    error_log("Error fetching dashboard data: " . $e->getMessage());
    if ($isAjax) {
        sendJsonResponse('error', 'Gagal mengambil data dashboard: ' . $e->getMessage());
    } else {
        die("Gagal mengambil data dashboard: " . $e->getMessage());
    }
}
?>

<main class="dashboard-content">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama'] ?? ''); ?> 👋</h2>
    <p>Berikut ringkasan statistik sistem penilaian pegawai Anda.</p>

    <!-- Card Pegawai Terbaik -->
    <div class="best-employee-container">
        <div class="card best-employee" onclick='showBestEmployeeDetails(<?php
                                                                            echo $bestPegawai ? json_encode([
                                                                                'id' => $bestPegawai['id'],
                                                                                'nama' => $bestPegawai['nama'],
                                                                                'nip' => $bestPegawai['nip'],
                                                                                'jabatan' => $bestPegawai['jabatan'],
                                                                                'rata' => number_format($bestPegawai['rata'], 2)
                                                                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) : '{}';
                                                                            ?>)'>
            <i class="fas fa-trophy"></i>
            <h3><?php echo $bestPegawai ? htmlspecialchars($bestPegawai['nama']) : 'Tidak Ada'; ?></h3>
            <p>Pegawai Terbaik</p>
            <?php if ($bestPegawai): ?>
                <p class="best-employee-score">Rata-rata: <?php echo number_format($bestPegawai['rata'], 2); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Card Statistik -->
    <div class="card-container">
        <div class="card">
            <i class="fas fa-users"></i>
            <h3><?php echo $totalPegawai; ?></h3>
            <p>Total Pegawai</p>
        </div>
        <div class="card">
            <i class="fas fa-list"></i>
            <h3><?php echo $totalKriteria; ?></h3>
            <p>Kriteria Penilaian</p>
        </div>
        <div class="card">
            <i class="fas fa-clipboard-check"></i>
            <h3><?php echo $totalPenilaian; ?></h3>
            <p>Pegawai Dinilai</p>
        </div>
        <div class="card">
            <i class="fas fa-star"></i>
            <h3><?php echo $totalNilai; ?></h3>
            <p>Total Nilai Masuk</p>
        </div>
    </div>

    <!-- Grafik -->
    <div class="chart-container">
        <h3>3 Pegawai Teratas</h3>
        <canvas id="chartPegawai"></canvas>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = {
        labels: <?php echo json_encode($labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?: '[]'; ?>,
        data: <?php echo json_encode($data, JSON_NUMERIC_CHECK) ?: '[]'; ?>
    };
    console.log('chartData:', chartData);
</script>
<script src="assets/js/dashboard.js"></script>

<?php
require_once "includes/footer.php";
ob_end_flush();
?>
</body>

</html>