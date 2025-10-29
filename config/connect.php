<?php
$servername = "localhost";
$username = "root"; // default user XAMPP
$password = ""; // kosongin kalau belum diatur password
$database = "e-reports"; // pastikan nama database sesuai di phpMyAdmin

// buat koneksi ke MySQL
$conn = new mysqli($servername, $username, $password, $database);

// cek koneksi
if ($conn->connect_error) {
    echo "Koneksi gagal: " . $conn->connect_error;
    exit();
}
// kalau gak mau muncul tulisan "koneksi berhasil", hapus echo di bawah
// echo "Koneksi berhasil";
?>
