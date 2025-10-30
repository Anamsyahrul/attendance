<?php
include 'koneksi.php';

$stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? trim((string)$_GET['msg']) : '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <header class="page-head">
        <h1>Produk</h1>
        <div class="actions">
            <a href="create.php" class="btn btn-primary">Tambah Produk</a>
        </div>
    </header>

    <?php if ($msg): ?>
        <div class="flash"><?= e($msg) ?></div>
    <?php endif; ?>

    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Detail</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!$products): ?>
                <tr>
                    <td colspan="5" class="muted">Belum ada data.</td>
                </tr>
                <?php else: foreach ($products as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['foto']) && file_exists(__DIR__ . '/uploads/' . $p['foto'])): ?>
                            <img class="thumb" src="uploads/<?= e($p['foto']) ?>" alt="<?= e($p['nama']) ?>">
                        <?php else: ?>
                            <span class="muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['nama']) ?></td>
                    <td><?= nl2br(e($p['detail'])) ?></td>
                    <td><?= 'Rp ' . number_format((float)$p['harga'], 2, ',', '.') ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
                            <form action="hapus.php" method="post" onsubmit="return confirm('Yakin hapus?');"><!-- FIX -->
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><!-- FIX -->
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
