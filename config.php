<?php
session_start();
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'stat_hosp');

function getDB() {
    try {
        return new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $e) { die("Koneksi Gagal: " . $e->getMessage()); }
}

function hitungIndikator($hp, $tt, $jml_keluar, $periode_hari = 30) {
    $bor = ($jml_keluar > 0) ? ($hp / ($tt * $periode_hari)) * 100 : 0;
    $los = ($jml_keluar > 0) ? ($hp / $jml_keluar) : 0;
    $toi = ($jml_keluar > 0) ? (($tt * $periode_hari) - $hp) / $jml_keluar : 0;
    $bto = ($tt > 0) ? ($jml_keluar / $tt) : 0;

    return [
        'bor' => round($bor, 2),
        'los' => round($los, 2),
        'toi' => round($toi, 2),
        'bto' => round($bto, 2)
    ];
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: admin_login.php");
        exit;
    }
}
?>