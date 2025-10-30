<?php
session_start();
include('db.php');

// Jika pengguna belum login, alihkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$id = $_GET['id'];

// Cek apakah ID ada di URL
if (isset($id)) {
    // Ambil data foto dari database sebelum dihapus
    $sql = "SELECT foto FROM users WHERE id=$id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    // Path ke file foto yang akan dihapus
    $foto_path = "uploads/" . $user['foto'];

    // Menghapus data dari database
    $sql = "DELETE FROM users WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        // Menghapus foto dari folder jika file foto ada
        if (file_exists($foto_path)) {
            unlink($foto_path); // Menghapus file foto
        }
        header("Location: index.php"); // Redirect ke daftar pengguna setelah berhasil
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
