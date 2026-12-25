<?php
session_start();
require_once '../config/koneksi.php';

// Inisialisasi keranjang
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Tambah item ke keranjang
if (isset($_GET['tambah'])) {
    $id = (int) $_GET['tambah'];
    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]++;
    } else {
        $_SESSION['keranjang'][$id] = 1;
    }
    header('Location: keranjang.php');
    exit;
}

// Hapus item
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);
    header('Location: keranjang.php');
    exit;
}

// Ambil data menu dari keranjang
$items = [];
$total = 0;
foreach ($_SESSION['keranjang'] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = :id AND is_active = TRUE");
    $stmt->execute([':id' => $id]);
    $menu = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($menu) {
        $subtotal = $menu['harga'] * $qty;
        $total += $subtotal;
        $items[] = ['menu' => $menu, 'qty' => $qty, 'subtotal' => $subtotal];
    }
}

// Proses checkout
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $jenis = $_POST['jenis_pesanan'] ?? 'Katering';
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (empty($items) || $nama === '' || $no_hp === '') {
        $pesan = 'Keranjang kosong atau data pemesan belum lengkap.';
    } elseif ($jenis === 'Katering') {
        // Simpan ke tabel pesanan
        $stmt = $pdo->prepare("INSERT INTO pesanan (nama_pelanggan, no_hp, total, status) VALUES (:nama, :no_hp, :total, 'pending') RETURNING id");
        $stmt->execute([':nama' => $nama, ':no_hp' => $no_hp, ':total' => $total]);
        $pesanan_id = $stmt->fetchColumn();

        foreach ($items as $item) {
            $stmt2 = $pdo->prepare("INSERT INTO detail_pesanan (pesanan_id, menu_id, qty, subtotal) VALUES (:pid, :mid, :qty, :subtotal)");
            $stmt2->execute([
                ':pid' => $pesanan_id,
                ':mid' => $item['menu']['id'],
                ':qty' => $item['qty'],
                ':subtotal' => $item['subtotal']
            ]);
        }
        unset($_SESSION['keranjang']);
        $pesan = 'Pesanan katering berhasil disimpan! Total: Rp ' . number_format($total, 0, ',', '.');
    } else {
        // Sedekah Jumat
        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO sedekah_jumat (nama, nominal, menu_id, jumlah, total) VALUES (:nama, :nominal, :menu_id, :jumlah, :total)");
            $stmt->execute([
                ':nama' => $nama,
                ':nominal' => $item['subtotal'],
                ':menu_id' => $item['menu']['id'],
                ':jumlah' => $item['qty'],
                ':total' => $item['subtotal']
            ]);
        }
        unset($_SESSION['keranjang']);
        $pesan = 'Sedekah Jumat berhasil disimpan! Total: Rp ' . number_format($total, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - Uni's Kitchen</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border-bottom: 1px solid #E8D8C3; padding: 10px; text-align: left; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #E8D8C3; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 20px; background: #A67B5B; color: white; border: none; border-radius: 8px; cursor: pointer; }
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
    <h1>Keranjang Pesanan</h1>
    <?php if ($pesan): ?><p style="color:green;"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>

    <?php if (empty($items)): ?>
        <p>Keranjang masih kosong. <a href="menu.php">Pilih Menu</a></p>
    <?php else: ?>
        <table>
            <tr><th>Menu</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['menu']['nama']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                <td><a href="?hapus=<?= $item['menu']['id'] ?>">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <h3>Total: Rp <?= number_format($total, 0, ',', '.') ?></h3>

        <form method="POST">
            <label>Jenis Pesanan</label>
            <select name="jenis_pesanan" required>
                <option value="Katering">Katering</option>
                <option value="Sedekah Jumat">Sedekah Jumat</option>
            </select>
            <label>Nama Pemesan / Pemberi Sedekah</label>
            <input type="text" name="nama" required>
            <label>No HP</label>
            <input type="text" name="no_hp" required>
            <label>Alamat (Khusus Katering)</label>
            <textarea name="alamat"></textarea>
            <button type="submit" name="checkout">Checkout</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>