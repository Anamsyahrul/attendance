<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
}

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    echo 'Produk tidak ditemukan';
    exit;
}

$errors = [];
$nama = $product['nama'];
$detail = $product['detail'];
$harga = (string)$product['harga'];
$fotoSekarang = $product['foto'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string)($_POST['nama'] ?? ''));
    $detail = trim((string)($_POST['detail'] ?? ''));
    $harga = trim((string)($_POST['harga'] ?? ''));

    if ($nama === '' || mb_strlen($nama) > 255) {
        $errors[] = 'Nama wajib diisi (maks 255 karakter)';
    }
    if ($detail === '') {
        $errors[] = 'Detail wajib diisi';
    }
    if ($harga === '' || !is_numeric($harga) || (float)$harga < 0) {
        $errors[] = 'Harga wajib angka dan >= 0';
    }

    $fotoBaru = $fotoSekarang;
    if (!empty($_FILES['foto']['name'])) {
        $file = $_FILES['foto'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload foto gagal';
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $boleh = ['jpg','jpeg','png','gif'];
            if (!in_array($ext, $boleh, true)) {
                $errors[] = 'Format foto harus jpg, jpeg, png, atau gif';
            } else {
                if (!is_dir(__DIR__ . '/uploads')) {
                    mkdir(__DIR__ . '/uploads', 0777, true);
                }
                $namaBaru = 'foto_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                $tujuan = __DIR__ . '/uploads/' . $namaBaru;
                if (move_uploaded_file($file['tmp_name'], $tujuan)) {
                    if ($fotoSekarang && is_file(__DIR__ . '/uploads/' . $fotoSekarang)) {
                        @unlink(__DIR__ . '/uploads/' . $fotoSekarang);
                    }
                    $fotoBaru = $namaBaru;
                } else {
                    $errors[] = 'Gagal menyimpan foto baru';
                }
            }
        }
    }

    if (!$errors) {
        $u = $pdo->prepare('UPDATE products SET nama = ?, detail = ?, harga = ?, foto = ? WHERE id = ?');
        $u->execute([$nama, $detail, number_format((float)$harga, 2, '.', ''), $fotoBaru, $id]);
        header('Location: index.php?msg=' . urlencode('Produk berhasil diperbarui'));
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <header class="page-head">
        <h1>Edit Produk</h1>
        <div class="actions">
            <a href="index.php" class="btn">Kembali</a>
        </div>
    </header>

    <?php if ($errors): ?>
        <div class="panel" role="alert">
            <div class="stack">
                <?php foreach ($errors as $e): ?>
                    <div>- <?= e($e) ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="panel">
        <form action="" method="post" enctype="multipart/form-data" class="stack"><!-- FIX -->
            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" maxlength="255" required>
            </div>
            <div class="field">
                <label for="detail">Detail</label>
                <textarea id="detail" name="detail" rows="4" required><?= e($detail) ?></textarea>
            </div>
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" step="0.01" min="0" value="<?= e($harga) ?>" required>
            </div>
            <div class="field">
                <label for="foto">Foto</label>
                <input type="file" id="foto" name="foto" accept="image/*">
                <div class="muted">Kosongkan jika tidak ingin mengganti.</div>
                <div>
                    <?php if (!empty($fotoSekarang) && file_exists(__DIR__ . '/uploads/' . $fotoSekarang)): ?>
                        <img class="thumb" src="uploads/<?= e($fotoSekarang) ?>" alt="<?= e($nama) ?>">
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button><!-- FIX -->
                <a class="btn" href="index.php">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
