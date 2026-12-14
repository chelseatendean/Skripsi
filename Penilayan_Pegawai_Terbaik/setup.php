<?php
// Konfigurasi koneksi ke MySQL
$host = "localhost";
$user = "root";
$pass = "";

// Buat koneksi
try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Buat database jika belum ada
    $pdo->exec("CREATE DATABASE IF NOT EXISTS penilaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "Database 'penilaian_db' berhasil dibuat atau sudah ada.<br>";

    // Gunakan database
    $pdo->exec("USE penilaian_db");

    // 2. Buat tabel users jika belum ada
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        password VARCHAR(255)
    ) ENGINE=InnoDB;");
    echo "Tabel 'users' berhasil dibuat atau sudah ada.<br>";

    // 3. Buat tabel pegawai jika belum ada
    $pdo->exec("CREATE TABLE IF NOT EXISTS pegawai (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100),
        nip VARCHAR(50),
        jabatan VARCHAR(50)
    ) ENGINE=InnoDB;");
    echo "Tabel 'pegawai' berhasil dibuat atau sudah ada.<br>";

    // 4. Buat tabel kriteria jika belum ada
    $pdo->exec("CREATE TABLE IF NOT EXISTS kriteria (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kriteria VARCHAR(50),
        bobot FLOAT
    ) ENGINE=InnoDB;");
    echo "Tabel 'kriteria' berhasil dibuat atau sudah ada.<br>";

    // 5. Cek apakah tabel penilaian sudah ada
    $stmt = $pdo->query("SHOW TABLES LIKE 'penilaian'");
    if ($stmt->rowCount() > 0) {
        // Periksa apakah kolom bulan sudah ada
        $columns = $pdo->query("SHOW COLUMNS FROM penilaian LIKE 'bulan'");
        if ($columns->rowCount() == 0) {
            $pdo->exec("ALTER TABLE penilaian ADD bulan TINYINT NOT NULL");
            echo "Kolom 'bulan' berhasil ditambahkan ke tabel 'penilaian'.<br>";
        }

        // Periksa apakah kolom tahun sudah ada
        $columns = $pdo->query("SHOW COLUMNS FROM penilaian LIKE 'tahun'");
        if ($columns->rowCount() == 0) {
            $pdo->exec("ALTER TABLE penilaian ADD tahun SMALLINT NOT NULL");
            echo "Kolom 'tahun' berhasil ditambahkan ke tabel 'penilaian'.<br>";
        }

        // Periksa apakah ada data duplikat sebelum menambahkan unique constraint
        $stmt = $pdo->query("
            SELECT pegawai_id, kriteria_id, bulan, tahun, COUNT(*) as count
            FROM penilaian
            GROUP BY pegawai_id, kriteria_id, bulan, tahun
            HAVING count > 1
        ");
        $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($duplicates)) {
            echo "Terdeteksi data duplikat di tabel 'penilaian'. Menghapus duplikat...<br>";
            // Simpan hanya satu baris per kombinasi pegawai_id, kriteria_id, bulan, tahun
            $pdo->exec("
                CREATE TEMPORARY TABLE temp_penilaian
                SELECT id, pegawai_id, kriteria_id, bulan, tahun, nilai
                FROM penilaian
                WHERE id IN (
                    SELECT MIN(id)
                    FROM penilaian
                    GROUP BY pegawai_id, kriteria_id, bulan, tahun
                )
            ");
            $pdo->exec("TRUNCATE TABLE penilaian");
            $pdo->exec("
                INSERT INTO penilaian (id, pegawai_id, kriteria_id, bulan, tahun, nilai)
                SELECT id, pegawai_id, kriteria_id, bulan, tahun, nilai
                FROM temp_penilaian
            ");
            $pdo->exec("DROP TEMPORARY TABLE temp_penilaian");
            echo "Data duplikat berhasil dihapus.<br>";
        }

        // Isi kolom bulan dan tahun untuk data lama jika masih NULL
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM penilaian WHERE bulan IS NULL OR tahun IS NULL");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row['count'] > 0) {
            $default_bulan = date('n'); // Bulan saat ini
            $default_tahun = date('Y'); // Tahun saat ini
            $pdo->exec("
                UPDATE penilaian 
                SET bulan = $default_bulan, tahun = $default_tahun 
                WHERE bulan IS NULL OR tahun IS NULL
            ");
            echo "Data lama di tabel 'penilaian' diperbarui dengan bulan=$default_bulan dan tahun=$default_tahun.<br>";
        }

        // Periksa apakah constraint unique_pegawai_kriteria_periode sudah ada
        $constraints = $pdo->query("
            SELECT CONSTRAINT_NAME 
            FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
            WHERE TABLE_NAME = 'penilaian' 
            AND CONSTRAINT_TYPE = 'UNIQUE' 
            AND CONSTRAINT_NAME = 'unique_pegawai_kriteria_periode'
        ");
        if ($constraints->rowCount() == 0) {
            $pdo->exec("
                ALTER TABLE penilaian 
                ADD CONSTRAINT unique_pegawai_kriteria_periode 
                UNIQUE (pegawai_id, kriteria_id, bulan, tahun)
            ");
            echo "Unique constraint 'unique_pegawai_kriteria_periode' berhasil ditambahkan.<br>";
        } else {
            echo "Unique constraint 'unique_pegawai_kriteria_periode' sudah ada.<br>";
        }
    } else {
        // Buat tabel penilaian jika belum ada
        $pdo->exec("
            CREATE TABLE penilaian (
                id INT AUTO_INCREMENT PRIMARY KEY,
                pegawai_id INT,
                kriteria_id INT,
                bulan TINYINT NOT NULL,
                tahun SMALLINT NOT NULL,
                nilai FLOAT,
                FOREIGN KEY (pegawai_id) REFERENCES pegawai(id) ON DELETE CASCADE,
                FOREIGN KEY (kriteria_id) REFERENCES kriteria(id) ON DELETE CASCADE,
                CONSTRAINT unique_pegawai_kriteria_periode UNIQUE (pegawai_id, kriteria_id, bulan, tahun)
            ) ENGINE=InnoDB;
        ");
        echo "Tabel 'penilaian' berhasil dibuat dengan struktur baru.<br>";
    }

    // 6. Buat akun admin default
    $username = "admin";
    $password = password_hash("admin123", PASSWORD_DEFAULT);

    // Cek apakah admin sudah ada
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        echo "Akun admin default berhasil dibuat. Username: admin, Password: admin123<br>";
    } else {
        echo "Akun admin sudah ada.<br>";
    }

    echo "Setup database selesai.<br>";
} catch (PDOException $e) {
    die("Gagal: " . $e->getMessage());
}
