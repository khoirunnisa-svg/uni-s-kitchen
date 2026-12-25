<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM menu WHERE id = :id");
$stmt->execute([':id' => $id]);
$menu = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$menu) {
    header('Location: menu.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (float) ($_POST['harga'] ?? 0);
    $kategori = $_POST['kategori'] ?? 'Makanan';
    $foto = $menu['foto'];

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid('menu_') . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/$foto");
    }

    $stmt = $pdo->prepare("UPDATE menu SET nama = :nama, deskripsi = :deskripsi, harga = :harga, foto = :foto, kategori = :kategori WHERE id = :id");
    $stmt->execute([
        ':nama' => $nama,
        ':deskripsi' => $deskripsi,
        ':harga' => $harga,
        ':foto' => $foto,
        ':kategori' => $kategori,
        ':id' => $id
    ]);

    header('Location: menu.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FDFBF7; color: #4A3B32; padding: 30px; }
        form { background: white; padding: 20px; border-radius: 12px; max-width: 500px; }
        label { display: block; margin: 10px 0 5px; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #E8D8C3; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 20px; background: #A67B5B; color: white; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Menu</h1>
    <p><a href="menu.php">← Kembali</a></p>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama Menu</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($menu['nama']) ?>" required>
        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= htmlspecialchars($menu['deskripsi']) ?></textarea>
        <label>Harga</label>
        <input type="number" name="harga" value="<?= $menu['harga'] ?>" required>
        <label>Kategori</label>
        <select name="kategori">
            <option value="Makanan" <?= $menu['kategori'] === 'Makanan' ? 'selected' : '' ?>>Makanan</option>
            <option value="Minuman" <?= $menu['kategori'] === 'Minuman' ? 'selected' : '' ?>>Minuman</option>
            <option value="Snack" <?= $menu['kategori'] === 'Snack' ? 'selected' : '' ?>>Snack</option>
            <option value="Paket" <?= $menu['kategori'] === 'Paket' ? 'selected' : '' ?>>Paket</option>
        </select>
        <label>Foto (opsional)</label>
        <input type="file" name="foto" accept="image/*">
        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>