<?php
require '../config/connect.php';
// buat variable yang menampung id 
$id = $_GET['id'];


// buat method untuk menghapus data
if (isset($id)) {
    $conn->query("DELETE FROM users WHERE id = $id");
}

    // pengecekan apakah data berhasil dihapus
    if ($conn->affected_rows > 0) {
        echo "<script>alert('Data berhasil dihapus!'); document.location='index.php';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus!'); document.location='index.php';</script>";
    }
    echo "<br>";
    mysqli_close($conn);
    header("Location: user-management.php");







?>