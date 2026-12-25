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

// Update qty
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = (int) $qty;
        if ($qty <= 0) {
            unset($_SESSION['keranjang'][$id]);
        } else {
            $_SESSION['keranjang'][$id] = $qty;
        }
    }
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

$pesan = '';
$nomor_pesanan = '';

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $jenis = $_POST['jenis_pesanan'] ?? 'Katering';
    $nama = trim($_POST['nama'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (empty($items) || $nama === '' || $no_hp === '') {
        $pesan = 'Keranjang kosong atau data pemesan belum lengkap.';
    } elseif ($jenis === 'Katering') {
        // Generate nomor pesanan unik
        $nomor_pesanan = 'PESAN-' . date('YmdHis') . '-' . rand(100, 999);

        $stmt = $pdo->prepare("INSERT INTO pesanan (nomor_pesanan, nama_pelanggan, no_hp, alamat, total, status) VALUES (:nomor, :nama, :no_hp, :alamat, :total, 'pending') RETURNING id");
        $stmt->execute([
            ':nomor' => $nomor_pesanan,
            ':nama' => $nama,
            ':no_hp' => $no_hp,
            ':alamat' => $alamat,
            ':total' => $total
        ]);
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
        $pesan = 'Pesanan katering berhasil disimpan! Nomor Pesanan: ' . $nomor_pesanan . ' | Total: Rp ' . number_format($total, 0, ',', '.');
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border-bottom: 1px solid #E8D8C3; padding: 10px; text-align: left; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #E8D8C3; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 20px; background: #A67B5B; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-kembali { display: inline-block; margin-bottom: 15px; color: #A67B5B; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
<div class="container">
    <a href="menu.php" class="btn-kembali">← Kembali ke Menu</a>
    <h1>Keranjang Pesanan</h1>

    <?php if ($pesan): ?>
        <p style="color:green; font-weight:600;"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <p>Keranjang masih kosong. <a href="menu.php">Pilih Menu</a></p>
    <?php else: ?>
        <form method="POST">
            <table>
                <tr><th>Menu</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['menu']['nama']) ?></td>
                    <td>
                        <input type="number" name="qty[<?= $item['menu']['id'] ?>]" value="<?= $item['qty'] ?>" min="1" style="width:70px;">
                    </td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    <td><a href="?hapus=<?= $item['menu']['id'] ?>" style="color:red;">Hapus</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <button type="submit" name="update_qty">Update Jumlah</button>
        </form>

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