<?php
require_once 'config.php';
checkLogin();
$db = getDB();
$stmt = $db->query("SELECT * FROM data_statistik ORDER BY tahun DESC, bulan DESC");
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Stat-Hosp</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>LAPORAN INDIKATOR BARBER JOHNSON</h1>
        <h3>Rumah Sakit Stat-Hosp</h3>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?></p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan/Tahun</th>
                <th>Ruangan</th>
                <th>TT</th>
                <th>BOR</th>
                <th>LOS</th>
                <th>TOI</th>
                <th>BTO</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $d): 
                $i = hitungIndikator($d['hari_perawatan'], $d['jumlah_tt'], $d['pasien_keluar']);
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['bulan'] ?>/<?= $d['tahun'] ?></td>
                <td><?= $d['ruangan'] ?></td>
                <td><?= $d['jumlah_tt'] ?></td>
                <td><?= $i['bor'] ?>%</td>
                <td><?= $i['los'] ?> hari</td>
                <td><?= $i['toi'] ?> hari</td>
                <td><?= $i['bto'] ?> kali</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>