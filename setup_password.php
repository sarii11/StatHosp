<?php
require_once 'config.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama'];
    $db = getDB();
    $stmt = $db->prepare("UPDATE admin SET password=?, nama=? WHERE username=?");
    $stmt->execute([$pass, $nama, $user]);
    $msg = "Password berhasil diupdate! Silahkan login.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Stat-Hosp</title>
    <style>
        body { font-family: 'Segoe UI'; background: linear-gradient(135deg, #1e3c72, #2a5298); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: white; }
        .card { background: white; color: #333; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 350px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2a5298; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center">🛠 Setup Admin</h2>
        <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username (admin)" required>
            <input type="password" name="password" placeholder="Password Baru" required>
            <button type="submit">SIMPAN PERUBAHAN</button>
        </form>
        <p style="text-align:center; font-size: 0.8rem;"><a href="admin_login.php">Ke Halaman Login</a></p>
    </div>
</body>
</html>