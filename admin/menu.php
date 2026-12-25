<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$pesan = '';

// Hapus / Nonaktifkan menu
if (isset($_GET['nonaktifkan'])) {
    $id = (int) $_GET['nonaktifkan'];
    $stmt = $pdo->prepare("UPDATE menu SET is_active = FALSE WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: menu.php');
    exit;
}

if (isset($_GET['aktifkan'])) {
    $id = (int) $_GET['aktifkan'];
    $stmt = $pdo->prepare("UPDATE menu SET is_active = TRUE WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: menu.php');
    exit;
}

// Ambil semua menu (termasuk nonaktif)
$stmt = $pdo->query("SELECT * FROM menu ORDER BY id ASC");
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #E8D8C3; text-align: left; }
        th { background: #A67B5B; color: white; }
        a { color: #A67B5B; text-decoration: none; font-weight: 600; }
        .btn { display: inline-block; padding: 8px 15px; background: #A67B5B; color: white; border-radius: 8px; margin-bottom: 15px; }
        .status-aktif { color: green; font-weight: 600; }
        .status-nonaktif { color: red; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Kelola Menu</h1>
    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>
    <p><a href="menu_tambah.php" class="btn">+ Tambah Menu</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($menus as $m): ?>
        <tr>
            <td><?= $m['id'] ?></td>
            <td><?= htmlspecialchars($m['nama']) ?></td>
            <td><?= htmlspecialchars($m['kategori']) ?></td>
            <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
            <td>
                <?php if ($m['is_active']): ?>
                    <span class="status-aktif">Aktif</span>
                <?php else: ?>
                    <span class="status-nonaktif">Nonaktif</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="menu_edit.php?id=<?= $m['id'] ?>">Edit</a> |
                <?php if ($m['is_active']): ?>
                    <a href="?nonaktifkan=<?= $m['id'] ?>" onclick="return confirm('Nonaktifkan menu ini?')">Nonaktifkan</a>
                <?php else: ?>
                    <a href="?aktifkan=<?= $m['id'] ?>">Aktifkan</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>