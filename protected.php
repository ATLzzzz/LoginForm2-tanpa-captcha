<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Protected</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="container">
        <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?></h2>
        <p>Anda berhasil login.</p>
        <form method="post" action="logout.php">
            <button type="submit"
                style="margin-top:1rem; padding:0.4rem 0.8rem; cursor:pointer; background:#8e2de2; color:#fff; border-radius:4px;">Logout</button>
        </form>
    </main>
</body>

</html>