<?php
session_start();
include('db.php');

// Jika pengguna belum login, alihkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Jika foto baru di-upload
    if ($_FILES['foto']['name']) {
        $foto = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_folder = "uploads/" . $foto;
        move_uploaded_file($foto_tmp, $foto_folder);
        $sql = "UPDATE users SET nama='$nama', alamat='$alamat', tempat_lahir='$tempat_lahir', 
                tanggal_lahir='$tanggal_lahir', agama='$agama', no_hp='$no_hp', email='$email', 
                password='$password', foto='$foto' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET nama='$nama', alamat='$alamat', tempat_lahir='$tempat_lahir', 
                tanggal_lahir='$tanggal_lahir', agama='$agama', no_hp='$no_hp', email='$email', 
                password='$password' WHERE id=$id";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pengguna</title>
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
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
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
            transition: border-color 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #4CAF50;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        select {
            cursor: pointer;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        /* Tombol Kembali */
        .back-btn {
            background-color: #f44336; /* Merah untuk tombol kembali */
            color: white;
            text-decoration: none;
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            margin-top: 10px;
            width: 100%;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background-color: #d32f2f;
        }

        /* Tombol Reset */
        .reset-btn {
            background-color: #FF9800; /* Oranye untuk tombol reset */
            color: white;
            display: inline-block;
            text-decoration: none;
            width: 100%;
        }

        .reset-btn:hover {
            background-color: #fb8c00;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .container {
                width: 90%;
                padding: 20px;
            }

            form {
                margin-bottom: 20px;
            }

            input, textarea, select, button {
                width: 100%;
            }

            button {
                margin-top: 10px;
            }

        }

    </style>
</head>
<body>

    <h1>Edit Data Pengguna</h1>

    <div class="container">
        <!-- Form Edit Data -->
        <form action="edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama" value="<?= $user['nama'] ?>" required>
            <textarea name="alamat" required><?= $user['alamat'] ?></textarea>
            <input type="text" name="tempat_lahir" value="<?= $user['tempat_lahir'] ?>" required>
            <input type="date" name="tanggal_lahir" value="<?= $user['tanggal_lahir'] ?>" required>
            <select name="agama" required>
                <option value="Islam" <?= ($user['agama'] == 'Islam') ? 'selected' : '' ?>>Islam</option>
                <option value="Kristen" <?= ($user['agama'] == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                <option value="Katolik" <?= ($user['agama'] == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                <option value="Hindu" <?= ($user['agama'] == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                <option value="Budha" <?= ($user['agama'] == 'Budha') ? 'selected' : '' ?>>Budha</option>
                <option value="Konghucu" <?= ($user['agama'] == 'Konghucu') ? 'selected' : '' ?>>Konghucu</option>
            </select>
            <input type="text" name="no_hp" value="<?= $user['no_hp'] ?>" required>
            <input type="email" name="email" value="<?= $user['email'] ?>" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="file" name="foto" accept="image/*">
            <button type="submit">Update</button>
        </form>

        <!-- Tombol Kembali -->
        <a href="index.php" class="back-btn">Kembali ke Daftar Pengguna</a>

    </div>

</body>
</html>
