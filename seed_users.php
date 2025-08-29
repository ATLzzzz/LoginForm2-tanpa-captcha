<?php
// Jalankan sekali untuk menambahkan user default.
require __DIR__ . '/config.php';

$users = [
    ['admin_ssdlc', 'A5j!K9@Lp$3q', 'User Admin (Hak akses penuh)'],
    ['dev_lead', 's#D8fG!zX2vP', 'User Pimpinan Pengembang (Hak akses penuh)'],
    ['data_analyst', '7*cVbN@mK4hJ', 'User Analis Data (Bisa baca dan tulis data)'],
    ['report_user', 'R#9pT!qW3eY&', 'User untuk Laporan (Hanya bisa baca data)'],
    ['backup_op', 'Z@x1C2v$bN*m', 'User untuk Operasi Backup (Hanya bisa baca dan mengunci tabel)'],
    ['guest_access', 'password123', 'User Tamu (Hanya bisa baca)'],
    ['test_user1', 'ssdlc_pass', 'User untuk Testing (Bisa CRUD)'],
    ['viewer_01', 'lihatsaja', 'User Penampil Data (Hanya bisa baca)'],
    ['dev_junior', 'dev12345', 'User Pengembang Junior (Bisa CRUD)'],
    ['marketing_user', 'marketing', 'User Marketing (Hanya bisa baca)'],
];

// Pastikan tabel ada
$pdo->exec("CREATE TABLE IF NOT EXISTS users (\n  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,\n  username VARCHAR(100) NOT NULL UNIQUE,\n  password VARCHAR(255) NULL,\n  password_hash VARCHAR(255) NULL,\n  description VARCHAR(255) NULL,\n  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$inserted = 0;
$skipped = 0;
$check = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
$ins = $pdo->prepare('INSERT INTO users (username,password_hash,description) VALUES (?,?,?)');
foreach ($users as [$u, $p, $d]) {
    $check->execute([$u]);
    if ($check->fetch()) {
        $skipped++;
        continue;
    }
    $hash = password_hash($p, PASSWORD_DEFAULT);
    $ins->execute([$u, $hash, $d]);
    $inserted++;
}

echo "Selesai. Ditambahkan: {$inserted}, dilewati (sudah ada): {$skipped}.";
