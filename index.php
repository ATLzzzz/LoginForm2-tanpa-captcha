<?php
session_start();
// Generate CSRF token jika belum ada
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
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
        <form action="login.php" method="post" autocomplete="off" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <div class="field">
                <label for="username">Username</label>
                <div class="input-wrap no-icon">
                    <input type="text" name="username" id="username" placeholder="Nama pengguna" required autofocus />
                </div>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap no-icon">
                    <input type="password" name="password" id="password" placeholder="Kata sandi" required />
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn-primary" aria-label="Login"><span>Masuk</span></button>
            </div>
        </form>
        <div class="meta">Masukkan kredensial Anda untuk mengakses sistem.</div>
    </main>
</body>

</html>