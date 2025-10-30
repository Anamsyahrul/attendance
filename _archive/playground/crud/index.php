<?php
session_start();
include('db.php');

// Jika pengguna belum login, alihkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


// Menjalankan query untuk mengambil data
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Pastikan query berhasil
if ($result === false) {
    die("Error: Gagal menjalankan query.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            padding: 20px;
            color: #333;
            margin-top: 40px;
            font-size: 2rem;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        /* Form Styles */
        form {
            display: block;
            margin-bottom: 30px;
        }

        input, textarea, select, button {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f4f4f4;
        }

        .actions {
            display: flex;
            gap: 10px; /* Menambahkan jarak antar tombol */
            justify-content: center; /* Menyusun tombol di tengah */
        }

        .actions a {
            color: #4CAF50;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            border: 1px solid #4CAF50;
            transition: background-color 0.3s, color 0.3s;
        }

        .actions a:hover {
            background-color: #4CAF50;
            color: white;
        }

        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

        .add-btn {
            background-color: #4CAF50; /* Hijau untuk tombol tambah */
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            display: inline-block;
            margin: 20px 0;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .add-btn:hover {
            background-color: #45a049;
        }

    </style>
    <script>
        // Konfirmasi hapus
        function confirmDelete(id) {
            if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                window.location.href = 'delete.php?id=' + id; // Jika ya, lanjutkan ke delete.php
            }
        }
    </script>
</head>
<body>

    <h1>Data Pengguna</h1>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <a href="create.php" class="add-btn">Tambah Data Pengguna</a>
            <div>
                <span style="margin-right: 10px;">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</span>
                <a href="logout.php" class="add-btn" style="background-color: #f44336;">Logout</a>
            </div>
        </div>

        <h2>Data Pengguna</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Agama</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['tempat_lahir'] ?></td>
                <td><?= $row['tanggal_lahir'] ?></td>
                <td><?= $row['agama'] ?></td>
                <td><?= $row['no_hp'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><img src="uploads/<?= $row['foto'] ?>" alt="Foto"></td>
                <td class="actions">
                    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                    <a href="javascript:void(0);" onclick="confirmDelete(<?= $row['id'] ?>)">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <?php $conn->close(); // Menutup koneksi setelah selesai ?>

</body>
</html>
