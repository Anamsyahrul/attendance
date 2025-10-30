<?php
session_start();
include('koneksi.php');

// Jika pengguna belum login, alihkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


// Mengecek apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Proses upload foto dengan mengganti nama foto sesuai nama pengguna
    if ($_FILES['foto']['name']) {
        $foto = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_extension = pathinfo($foto, PATHINFO_EXTENSION); // Mendapatkan ekstensi foto
        $new_foto_name = strtolower(str_replace(' ', '_', $nama)) . '.' . $foto_extension; // Nama baru foto
        $foto_folder = "uploads/" . $new_foto_name;

        // Pindahkan file foto ke folder uploads
        move_uploaded_file($foto_tmp, $foto_folder);
    }

    // Query untuk menyimpan data ke database
    $sql = "INSERT INTO users (nama, alamat, tempat_lahir, tanggal_lahir, agama, no_hp, email, password, foto) 
            VALUES ('$nama', '$alamat', '$tempat_lahir', '$tanggal_lahir', '$agama', '$no_hp', '$email', '$password', '$new_foto_name')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Redirect ke halaman daftar pengguna setelah berhasil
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
    <title>Tambah Data Pengguna</title>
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

        /* Tombol Wrapper */
        .button-container {
            display: flex;
            gap: 10px; /* Menambahkan jarak antar tombol */
            flex-direction: row;
            justify-content: space-between; /* Membuat tombol terpisah dengan jarak yang seragam */
            margin-top: 20px;
        }

        .back-btn, .reset-btn {
            background-color: #f44336; /* Merah untuk tombol kembali */
            color: white;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .back-btn:hover, .reset-btn:hover {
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

            .button-container {
                flex-direction: column; /* Menyusun tombol secara vertikal di perangkat kecil */
            }
        }

    </style>
</head>
<body>

    <h1>Tambah Data Pengguna</h1>

    <div class="container">
        <form action="create.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <textarea name="alamat" placeholder="Alamat" required></textarea>
            <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" required>
            <input type="date" name="tanggal_lahir" required>
            <select name="agama" required>
                <option value="" disabled selected>Pilih Agama</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Konghucu">Konghucu</option>
            </select>
            <input type="text" name="no_hp" placeholder="No. HP" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="file" name="foto" accept="image/*" required>
            <button type="submit">Tambah</button>
        </form>

        <!-- Tombol Kembali dan Reset -->
        <div class="button-container">
            <a href="index.php" class="back-btn">Kembali ke Daftar Pengguna</a>
            <a href="create.php" class="reset-btn">Reset Form</a>
        </div>
    </div>

</body>
</html>
