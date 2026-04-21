<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $sql = "INSERT INTO data_statistik (bulan, tahun, ruangan, jumlah_tt, hari_perawatan, pasien_keluar) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['bulan'], $_POST['tahun'], $_POST['ruangan'], $_POST['tt'], $_POST['hp'], $_POST['keluar']]);
    header("Location: admin.php?page=laporan");
}
?>