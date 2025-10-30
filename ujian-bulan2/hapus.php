<?php

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metode tidak diizinkan';
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

$stmt = $pdo->prepare('SELECT foto FROM products WHERE id = ?'); // FIX
$stmt->execute([$id]);
$row = $stmt->fetch();

if ($row) {
    $pdo->beginTransaction();
    try {
        $del = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $del->execute([$id]);
        if (!empty($row['foto'])) {
            $path = __DIR__ . '/uploads/' . $row['foto'];
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $pdo->commit();
    } catch (Throwable $t) {
        $pdo->rollBack();
        throw $t;
    }
}

header('Location: index.php?msg=' . urlencode('Produk berhasil dihapus'));
exit;
