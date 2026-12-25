<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Uni's Kitchen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; padding: 30px; }
        a { color: #A67B5B; text-decoration: none; font-weight: 600; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); max-width: 500px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>!</p>
        <ul>
            <li><a href="menu.php">Kelola Menu</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>