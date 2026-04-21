CREATE DATABASE IF NOT EXISTS stat_hosp;
USE stat_hosp;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE data_statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bulan INT NOT NULL,
    tahun INT NOT NULL,
    ruangan VARCHAR(100) NOT NULL,
    jumlah_tt INT NOT NULL, -- Tempat Tidur
    hari_perawatan INT NOT NULL,
    pasien_keluar INT NOT NULL, -- Hidup + Mati
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User default: admin | pass: admin123 (nanti diupdate lewat setup_password)
INSERT INTO admin (username, password, nama) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');