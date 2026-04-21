<?php
require_once 'config.php';
checkLogin();
$db = getDB();
$page = $_GET['page'] ?? 'dashboard';

// Ambil data untuk grafik & tabel
$stmt = $db->query("SELECT * FROM data_statistik ORDER BY tahun DESC, bulan DESC");
$all_data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stat-Hosp | Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --primary: #2c3e50; --accent: #3498db; --bg: #f8f9fa; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--bg); }
        .sidebar { width: 260px; height: 100vh; background: var(--primary); color: white; position: fixed; }
        .sidebar h2 { padding: 20px; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar a { display: block; padding: 15px 25px; color: #bdc3c7; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 5px solid var(--accent); }
        .main-content { margin-left: 260px; padding: 30px; width: 100%; }
        .header { background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin: -30px -30px 30px -30px; display: flex; justify-content: space-between; }
        .card-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; }
        .card h3 { margin: 0; color: #7f8c8d; font-size: 0.9rem; }
        .card p { margin: 10px 0 0; font-size: 1.8rem; font-weight: bold; color: var(--primary); }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: var(--accent); color: white; }
        .btn { padding: 8px 15px; border-radius: 5px; text-decoration: none; color: white; cursor: pointer; border:none;}
        .btn-add { background: #27ae60; }
        .btn-print { background: #e67e22; }
        .form-group { margin-bottom: 15px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>STAT-HOSP</h2>
    <a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>">🏠 Dashboard Utama</a>
    <a href="?page=input" class="<?= $page=='input'?'active':'' ?>">📥 Input Data</a>
    <a href="?page=grafik" class="<?= $page=='grafik'?'active':'' ?>">📈 Grafik Barber Johnson</a>
    <a href="?page=laporan" class="<?= $page=='laporan'?'active':'' ?>">📑 Laporan & Tabel</a>
    <a href="admin_logout.php" style="color: #e74c3c; margin-top: 50px;">🚪 Keluar</a>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin:0">Panel Kendali - <?= ucfirst($page) ?></h2>
        <span>Halo, <strong><?= $_SESSION['nama'] ?></strong></span>
    </div>

    <?php if ($page == 'dashboard'): 
        $last = $all_data[0] ?? ['hari_perawatan'=>0, 'jumlah_tt'=>0, 'pasien_keluar'=>0];
        $ind = hitungIndikator($last['hari_perawatan'], $last['jumlah_tt'], $last['pasien_keluar']);
    ?>
        <div class="card-grid">
            <div class="card" style="border-bottom: 5px solid #3498db;"><h3>BOR (%)</h3><p><?= $ind['bor'] ?>%</p></div>
            <div class="card" style="border-bottom: 5px solid #2ecc71;"><h3>LOS (Hari)</h3><p><?= $ind['los'] ?></p></div>
            <div class="card" style="border-bottom: 5px solid #f1c40f;"><h3>TOI (Hari)</h3><p><?= $ind['toi'] ?></p></div>
            <div class="card" style="border-bottom: 5px solid #9b59b6;"><h3>BTO (Kali)</h3><p><?= $ind['bto'] ?></p></div>
        </div>
        <div class="card">
            <h3>Visualisasi Tren Efisiensi</h3>
            <canvas id="barberChart" height="100"></canvas>
        </div>

    <?php elseif ($page == 'input'): ?>
        <div class="card" style="max-width: 600px; margin: auto; text-align: left;">
            <h3>Input Data Rumah Sakit</h3>
            <form action="proses_simpan.php" method="POST">
                <div class="form-group"><label>Bulan (1-12)</label><input type="number" name="bulan" required></div>
                <div class="form-group"><label>Tahun</label><input type="number" name="tahun" value="2024" required></div>
                <div class="form-group"><label>Nama Ruangan</label><input type="text" name="ruangan" required></div>
                <div class="form-group"><label>Jumlah Tempat Tidur (TT)</label><input type="number" name="tt" required></div>
                <div class="form-group"><label>Total Hari Perawatan (HP)</label><input type="number" name="hp" required></div>
                <div class="form-group"><label>Pasien Keluar (Hidup+Mati)</label><input type="number" name="keluar" required></div>
                <button type="submit" class="btn btn-add">SIMPAN DATA</button>
            </form>
        </div>

    <?php elseif ($page == 'grafik'): ?>
        <div class="card">
            <h3>Diagram Barber Johnson</h3>
            <p>Titik koordinat pertemuan antara TOI (X) dan LOS (Y).</p>
            <canvas id="bjScatterChart"></canvas>
        </div>

    <?php elseif ($page == 'laporan'): ?>
        <div style="display:flex; justify-content: space-between; margin-bottom: 15px;">
            <h3>Data Historis Statistik</h3>
            <a href="cetak.php" target="_blank" class="btn btn-print">🖨️ Cetak Laporan PDF</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Bulan/Tahun</th>
                    <th>Ruangan</th>
                    <th>BOR</th>
                    <th>LOS</th>
                    <th>TOI</th>
                    <th>BTO</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($all_data as $d): 
                    $i = hitungIndikator($d['hari_perawatan'], $d['jumlah_tt'], $d['pasien_keluar']);
                ?>
                <tr>
                    <td><?= $d['bulan'] ?>/<?= $d['tahun'] ?></td>
                    <td><?= $d['ruangan'] ?></td>
                    <td><?= $i['bor'] ?>%</td>
                    <td><?= $i['los'] ?> hari</td>
                    <td><?= $i['toi'] ?> hari</td>
                    <td><?= $i['bto'] ?> kali</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
// Data dari PHP ke JavaScript
const chartLabels = <?= json_encode(array_reverse(array_column($all_data, 'bulan'))) ?>;
const dataBOR = <?= json_encode(array_reverse(array_map(function($d){ 
    return hitungIndikator($d['hari_perawatan'], $d['jumlah_tt'], $d['pasien_keluar'])['bor']; 
}, $all_data))) ?>;

// Grafik Tren di Dashboard Utama
if(document.getElementById('barberChart')) {
    new Chart(document.getElementById('barberChart'), {
        type: 'line',
        data: {
            labels: chartLabels.map(m => "Bulan " + m),
            datasets: [{ label: 'BOR (%)', data: dataBOR, borderColor: '#3498db', fill: true, backgroundColor: 'rgba(52, 152, 219, 0.1)' }]
        }
    });
}

// Grafik Scatter Barber Johnson (TOI vs LOS)
if(document.getElementById('bjScatterChart')) {
    const scatterData = <?= json_encode(array_map(function($d){
        $i = hitungIndikator($d['hari_perawatan'], $d['jumlah_tt'], $d['pasien_keluar']);
        return ['x' => $i['toi'], 'y' => $i['los']];
    }, $all_data)) ?>;

    new Chart(document.getElementById('bjScatterChart'), {
        type: 'scatter',
        data: {
            datasets: [{
                label: 'Posisi Efisiensi (Barber Johnson)',
                data: scatterData,
                backgroundColor: '#e74c3c',
                pointRadius: 8
            }]
        },
        options: {
            scales: {
                x: { title: { display: true, text: 'TOI (Hari)' }, min: 0, max: 15 },
                y: { title: { display: true, text: 'LOS (Hari)' }, min: 0, max: 15 }
            }
        }
    });
}
</script>
</body>
</html>