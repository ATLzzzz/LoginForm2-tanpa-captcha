<?php
session_start();
require __DIR__ . '/config.php';

// Buat tabel users jika belum ada
function ensureUsersTable(PDO $pdo)
{
    static $done = false;
    if ($done)
        return;
    $done = true;
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (\n  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,\n  username VARCHAR(100) NOT NULL UNIQUE,\n  password VARCHAR(255) NULL,\n  password_hash VARCHAR(255) NULL,\n  description VARCHAR(255) NULL,\n  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    } catch (Throwable $e) { /* silent */
    }
}

// Pastikan kolom password_hash ada; jika belum ada tambahkan.
function ensurePasswordHashColumn(PDO $pdo)
{
    static $done = false;
    if ($done)
        return;
    $done = true;
    try {
        $col = $pdo->query("SHOW COLUMNS FROM users LIKE 'password_hash'")->fetch();
        if (!$col) {
            $pdo->exec("ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL AFTER password");
        }
    } catch (Throwable $e) {
    }
}

ensureUsersTable($pdo);
ensurePasswordHashColumn($pdo);

// CSRF token simple
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $postedToken)) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        $error = 'Sesi kadaluarsa atau formulir tidak valid. Silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($username === '' || $password === '') {
            $error = 'Username / Password wajib diisi';
        } else {
            $stmt = $pdo->prepare('SELECT id, username, password, password_hash FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            $ok = false;
            if ($user) {
                if (!empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
                    $ok = true;
                } elseif (isset($user['password']) && $user['password'] !== '' && hash_equals($user['password'], $password)) {
                    try {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $up = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                        $up->execute([$newHash, $user['id']]);
                    } catch (Throwable $e) {
                    }
                    $ok = true;
                }
            }
            if ($ok) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: protected.php');
                exit;
            } else {
                $error = 'Username atau password salah';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <main class="container">
        <h2>Masuk</h2>
        <?php if (!empty($error)): ?>
            <div class="alert-error" role="alert" aria-live="assertive">
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
        <form method="post" action="login.php" autocomplete="off" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <div class="field">
                <label for="username">Username</label>
                <div class="input-wrap no-icon">
                    <input type="text" name="username" id="username" placeholder="Nama pengguna"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus />
                </div>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap no-icon">
                    <input type="password" name="password" id="password" placeholder="Kata sandi" required />
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn-primary" aria-label="Login">
                    <span>Masuk</span>
                </button>
            </div>
        </form>
        <div class="meta">Masukkan kredensial Anda untuk mengakses sistem.</div>
    </main>
</body>

</html>