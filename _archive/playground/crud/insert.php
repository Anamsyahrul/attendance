<?php
session_start();
include('db.php');

// Jika pengguna belum login, alihkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_folder = "uploads/" . $foto;
    move_uploaded_file($foto_tmp, $foto_folder);

    // SQL query untuk menambah data pengguna
    $sql = "INSERT INTO users (nama, alamat, tempat_lahir, tanggal_lahir, agama, no_hp, email, password, foto) 
            VALUES ('$nama', '$alamat', '$tempat_lahir', '$tanggal_lahir', '$agama', '$no_hp', '$email', '$password', '$foto')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close(); // Menutup koneksi setelah selesai
?>
