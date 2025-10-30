<?php
require_once __DIR__ . '/koneksi.php';

// Konfigurasi CRUD serbaguna (ganti sesuai tabel Anda)
$table = 'items';
$primaryKey = 'id';
$fields = [
    'name' => ['label' => 'Nama', 'type' => 'text', 'required' => true],
    'description' => ['label' => 'Deskripsi', 'type' => 'textarea'],
    'price' => ['label' => 'Harga', 'type' => 'number', 'step' => '0.01'],
];

// Utilitas kecil
function fieldValue(array $fields, string $key, array $source)
{
    $raw = $source[$key] ?? '';
    $type = $fields[$key]['type'] ?? 'text';
    if ($type === 'number') {
        return is_numeric($raw) ? 0 + $raw : null;
    }
    return is_string($raw) ? trim($raw) : '';
}

function validateRequired(array $fields, array $data): array
{
    $errors = [];
    foreach ($fields as $key => $meta) {
        if (!empty($meta['required'])) {
            $val = $data[$key] ?? '';
            if ($val === '' || $val === null) {
                $errors[$key] = ($meta['label'] ?? $key) . ' wajib diisi';
            }
        }
    }
    return $errors;
}

function buildUrl(array $params = []): string
{
    $base = basename(__FILE__);
    $merged = array_merge($_GET, $params);
    return $base . (empty($merged) ? '' : '?' . http_build_query($merged));
}

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$message = isset($_GET['msg']) ? (string) $_GET['msg'] : '';

// Handle POST actions (create / update / delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['_action']) && $_POST['_action'] === 'create') {
        $input = [];
        foreach (array_keys($fields) as $col) {
            $input[$col] = fieldValue($fields, $col, $_POST);
        }
        $errors = validateRequired($fields, $input);
        if ($errors) {
            $action = 'create';
        } else {
            $cols = array_keys($input);
            $placeholders = array_map(fn($c) => ':' . $c, $cols);
            $sql = 'INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', $placeholders) . ')';
            $stmt = $pdo->prepare($sql);
            foreach ($input as $col => $val) {
                $stmt->bindValue(':' . $col, $val);
            }
            $stmt->execute();
            header('Location: ' . buildUrl(['action' => 'list', 'msg' => 'Berhasil menambah data']));
            exit;
        }
    }

    if (isset($_POST['_action']) && $_POST['_action'] === 'update' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $input = [];
        foreach (array_keys($fields) as $col) {
            $input[$col] = fieldValue($fields, $col, $_POST);
        }
        $errors = validateRequired($fields, $input);
        if ($errors) {
            $action = 'edit';
        } else {
            $sets = [];
            foreach (array_keys($input) as $col) {
                $sets[] = $col . ' = :' . $col;
            }
            $sql = 'UPDATE ' . $table . ' SET ' . implode(',', $sets) . ' WHERE ' . $primaryKey . ' = :id';
            $stmt = $pdo->prepare($sql);
            foreach ($input as $col => $val) {
                $stmt->bindValue(':' . $col, $val);
            }
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            header('Location: ' . buildUrl(['action' => 'list', 'msg' => 'Berhasil mengubah data']));
            exit;
        }
    }

    if (isset($_POST['_action']) && $_POST['_action'] === 'delete' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $stmt = $pdo->prepare('DELETE FROM ' . $table . ' WHERE ' . $primaryKey . ' = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: ' . buildUrl(['action' => 'list', 'msg' => 'Berhasil menghapus data']));
        exit;
    }
}

// Fetch single row for edit view
$editing = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM ' . $table . ' WHERE ' . $primaryKey . ' = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $editing = $stmt->fetch();
    if (!$editing) {
        $message = 'Data tidak ditemukan';
        $action = 'list';
    }
}

// Get list for table view
$rows = [];
if ($action === 'list') {
    $rows = $pdo->query('SELECT * FROM ' . $table . ' ORDER BY ' . $primaryKey . ' DESC')->fetchAll();
}

// Tampilkan HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CRUD Offline - <?= e($table) ?></title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; margin: 24px; }
        .container { max-width: 980px; margin: 0 auto; }
        .topbar { display:flex; justify-content: space-between; align-items:center; }
        .btn { display:inline-block; padding:8px 12px; border:1px solid #444; background:#fafafa; text-decoration:none; color:#111; border-radius:6px; }
        .btn.primary { background:#111; color:#fff; border-color:#111; }
        .btn.danger { background:#b00020; color:#fff; border-color:#b00020; }
        .table { width:100%; border-collapse: collapse; margin-top: 12px; }
        .table th, .table td { border:1px solid #ddd; padding:8px; }
        .table th { background:#f3f3f3; text-align:left; }
        .flash { padding:10px 12px; background:#e7f6ec; border:1px solid #b7e1c0; color:#0a6b2b; border-radius:6px; margin:12px 0; }
        .error { color:#b00020; font-size: 0.9rem; }
        form .form-row { margin-bottom: 10px; }
        form label { display:block; margin-bottom: 6px; font-weight: 600; }
        form input[type="text"], form input[type="number"], form textarea { width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; }
        .actions { display:flex; gap:8px; }
    </style>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <script>
        function confirmBack(url){ if(confirm('Batalkan perubahan?')) { window.location.href = url; } }
    </script>
<?php endif; ?>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>CRUD: <?= e(ucfirst($table)) ?></h2>
        <div>
            <a class="btn" href="<?= e(buildUrl(['action' => 'list'])) ?>">Daftar</a>
            <a class="btn primary" href="<?= e(buildUrl(['action' => 'create'])) ?>">Tambah</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="flash"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
        <table class="table">
            <thead>
                <tr>
                    <th><?= e(strtoupper($primaryKey)) ?></th>
                    <?php foreach ($fields as $key => $meta): ?>
                        <th><?= e($meta['label'] ?? $key) ?></th>
                    <?php endforeach; ?>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="<?= 2 + count($fields) ?>">Belum ada data.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= e($r[$primaryKey]) ?></td>
                        <?php foreach (array_keys($fields) as $col): ?>
                            <td><?= e($r[$col]) ?></td>
                        <?php endforeach; ?>
                        <td class="actions">
                            <a class="btn" href="<?= e(buildUrl(['action' => 'edit', 'id' => $r[$primaryKey]])) ?>">Edit</a>
                            <form method="post" style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                <input type="hidden" name="_action" value="delete" />
                                <input type="hidden" name="id" value="<?= e($r[$primaryKey]) ?>" />
                                <button class="btn danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($action === 'create' || $action === 'edit'): ?>
        <?php
            $values = [];
            foreach (array_keys($fields) as $col) {
                $values[$col] = $action === 'edit' ? ($editing[$col] ?? '') : ($_POST[$col] ?? '');
            }
            $errors = $errors ?? [];
        ?>
        <form method="post">
            <input type="hidden" name="_action" value="<?= $action === 'edit' ? 'update' : 'create' ?>" />
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= e($editing[$primaryKey]) ?>" />
            <?php endif; ?>
            <?php foreach ($fields as $key => $meta): ?>
                <div class="form-row">
                    <label for="<?= e($key) ?>"><?= e($meta['label'] ?? $key) ?><?= !empty($meta['required']) ? ' *' : '' ?></label>
                    <?php if (($meta['type'] ?? 'text') === 'textarea'): ?>
                        <textarea id="<?= e($key) ?>" name="<?= e($key) ?>" rows="4"><?= e($values[$key]) ?></textarea>
                    <?php else: ?>
                        <input
                            type="<?= e($meta['type'] ?? 'text') ?>"
                            id="<?= e($key) ?>"
                            name="<?= e($key) ?>"
                            value="<?= e($values[$key]) ?>"
                            <?= isset($meta['step']) ? 'step="' . e($meta['step']) . '"' : '' ?>
                        />
                    <?php endif; ?>
                    <?php if (!empty($errors[$key])): ?>
                        <div class="error"><?= e($errors[$key]) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="actions">
                <button class="btn primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="confirmBack('<?= e(buildUrl(['action' => 'list'])) ?>')">Batal</button>
            </div>
        </form>
    <?php endif; ?>

</div>
</body>
</html>

