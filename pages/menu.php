<?php
require_once '../config/koneksi.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$sql = "SELECT * FROM menu WHERE is_active = TRUE";
$params = [];

if ($search !== '') {
    $sql .= " AND nama ILIKE :search";
    $params[':search'] = "%$search%";
}
if ($kategori !== '') {
    $sql .= " AND kategori = :kategori";
    $params[':kategori'] = $kategori;
}
$sql .= " ORDER BY nama";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Uni's Kitchen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; margin: 0; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        h1 { font-family: 'Playfair Display', serif; text-align: center; }
        .filter { display: flex; gap: 10px; justify-content: center; margin: 20px 0; flex-wrap: wrap; }
        .filter input, .filter select { padding: 10px; border: 1px solid #E8D8C3; border-radius: 8px; }
        .filter button { padding: 10px 20px; background: #A67B5B; color: white; border: none; border-radius: 8px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .card img { width: 100%; height: 150px; object-fit: cover; background: #E8D8C3; }
        .card-body { padding: 15px; }
        .card h3 { margin: 0 0 8px; font-size: 1.1rem; }
        .card p { color: #7A6A5E; font-size: 0.9rem; margin: 0 0 10px; }
        .harga { color: #A67B5B; font-weight: 600; font-size: 1.1rem; }
        .btn { display: inline-block; margin-top: 10px; padding: 8px 15px; background: #A67B5B; color: white; text-decoration: none; border-radius: 20px; font-size: 0.85rem; }
    </style>
</head>
<body>
    <nav style="background:#4A3B32; padding:12px 20px; display:flex; gap:20px; justify-content:center;">
    <a href="/uni-kitchen/index.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Home</a>
    <a href="/uni-kitchen/pages/menu.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Menu</a>
    <a href="/uni-kitchen/pages/keranjang.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Keranjang</a>
    <a href="/uni-kitchen/admin/login.php" style="color:#FDFBF7; text-decoration:none; font-weight:600;">Admin</a>
</nav>
    <div class="container">
        <h1>Menu Uni's Kitchen</h1>
</p>
        <form class="filter" method="GET">
            <input type="text" name="search" placeholder="Cari menu..." value="<?= htmlspecialchars($search) ?>">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Makanan" <?= $kategori === 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                <option value="Minuman" <?= $kategori === 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                <option value="Snack" <?= $kategori === 'Snack' ? 'selected' : '' ?>>Snack</option>
                <option value="Paket" <?= $kategori === 'Paket' ? 'selected' : '' ?>>Paket</option>
            </select>
            <button type="submit">Cari</button>
        </form>

        <div class="grid">
            <?php if (empty($menus)): ?>
                <p style="grid-column: 1/-1; text-align: center;">Menu tidak ditemukan.</p>
            <?php else: ?>
                <?php foreach ($menus as $menu): ?>
                    <div class="card">
                        <img src="../assets/images/<?= htmlspecialchars($menu['foto']) ?>" alt="<?= htmlspecialchars($menu['nama']) ?>">
                        <div class="card-body">
                            <h3><?= htmlspecialchars($menu['nama']) ?></h3>
                            <p><?= htmlspecialchars($menu['deskripsi']) ?></p>
                            <div class="harga">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
                            <a href="keranjang.php?tambah=<?= $menu['id'] ?>" class="btn">Tambah ke Keranjang</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>