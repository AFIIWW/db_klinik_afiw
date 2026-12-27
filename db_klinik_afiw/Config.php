<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Saat di-hosting, ganti 4 baris ini sesuai data dari hosting
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_klinik_afiw";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal. Periksa pengaturan di config.php.");
}

// Buat akun awal jika tabel users masih kosong
$cekUser = $conn->query("SELECT COUNT(*) AS jml FROM users")->fetch_assoc()['jml'];
if ((int)$cekUser === 0) {
    $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
    $akun = [
        ['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator Klinik', 'admin'],
        ['kasir', password_hash('kasir123', PASSWORD_DEFAULT), 'Staf Kasir', 'kasir'],
    ];
    foreach ($akun as $a) {
        $stmt->bind_param("ssss", $a[0], $a[1], $a[2], $a[3]);
        $stmt->execute();
    }
}

function getIdentitasKlinik($conn) {
    $data = $conn->query("SELECT * FROM identitas_klinik ORDER BY id_klinik ASC LIMIT 1")->fetch_assoc();
    return $data ?: [
        'id_klinik' => 0, 'nama_klinik' => 'Klinik Annisa',
        'alamat' => 'Jl Percetakan Negara No 2', 'kota' => 'Jakarta', 'telp' => '-'
    ];
}

// Nomor otomatis master: Ps-001, Dr-001, Obt-001
function generateKodeMaster($conn, $table, $column, $prefix) {
    $posisi = strlen($prefix) + 1;
    $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING($column, $posisi) AS UNSIGNED)) AS max_no FROM $table WHERE $column LIKE ?");
    $like = $prefix . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $max = (int)($stmt->get_result()->fetch_assoc()['max_no'] ?? 0);
    return $prefix . str_pad($max + 1, 3, '0', STR_PAD_LEFT);
}

// Nomor kwitansi: Inv/001/Bulan/Tahun
function generateNoKwitansi($conn, $tanggal = null) {
    $ts = $tanggal ? strtotime($tanggal) : time();
    $res = $conn->query("SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_kwitansi, '/', 2), '/', -1) AS UNSIGNED)) AS max_no FROM kwitansi WHERE no_kwitansi LIKE 'Inv/%'");
    $max = (int)($res->fetch_assoc()['max_no'] ?? 0);
    return "Inv/" . str_pad($max + 1, 3, '0', STR_PAD_LEFT) . "/" . date('m/Y', $ts);
}

function formatAngka($angka) { return number_format((float)$angka, 0, ',', '.'); }
function rupiah($angka) { return "Rp. " . formatAngka($angka); }