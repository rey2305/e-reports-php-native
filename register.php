<?php
// register.php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// biar mysqli lempar exception kalau error
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

include 'includes/header-auth.php';
require 'config/connect.php'; // pastikan file ini membuat $conn (mysqli)

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error: \$conn tidak ditemukan atau bukan mysqli. Cek file config/connect.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    // pastikan index ada sebelum trim
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $pass_confirm = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // validasi sederhana
    if ($username === '' || $email === '' || $password === '' || $pass_confirm === '') {
        echo "<script>alert('Semua field harus diisi'); window.location.href = 'register.php';</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid'); window.location.href = 'register.php';</script>";
        exit();
    }

    if ($password !== $pass_confirm) {
        echo "<script>alert('Konfirmasi password tidak sesuai'); window.location.href = 'register.php';</script>";
        exit();
    }

    try {
        // cek duplikasi email — gunakan tabel users
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($check === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email sudah terdaftar'); window.location.href = 'register.php';</script>";
            exit();
        }

        // hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // insert
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        if ($stmt === false) {
            throw new Exception("Prepare (INSERT) failed: " . $conn->error);
        }
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            echo "<script>alert('Registrasi berhasil, silakan login!'); window.location.href = 'index.php';</script>";
            exit();
        } else {
            // ini jarang kesampean karena mysqli_report sudah di-set, tapi tetap aman
            throw new Exception("Execute (INSERT) failed: " . $stmt->error);
        }
    } catch (Throwable $e) {
        // tampilkan pesan error lengkap + line (berguna untuk debugging)
        // HAPUS baris ini di production
        echo "<pre>Terjadi error: " . htmlspecialchars($e->getMessage()) . "\nFile: " . htmlspecialchars($e->getFile()) . " line " . $e->getLine() . "</pre>";
        exit();
    }
}
?>

<!-- HTML FORM -->
<div id="auth">
  <div class="row h-100">
    <div class="col-lg-5 col-12">
      <div id="auth-left">
        <div class="auth-logo">
          <a href="index.html"><img src="logo.svg" alt="Logo"></a>
        </div>
        <h1 class="auth-title">Sign Up</h1>
        <p class="auth-subtitle mb-5">Input your data to register to our website.</p>

        <form action="" method="post" novalidate>
          <div class="form-group position-relative has-icon-left mb-4">
            <input type="email" name="email" class="form-control form-control-xl" placeholder="Email" required>
            <div class="form-control-icon"><i class="bi bi-envelope"></i></div>
          </div>

          <div class="form-group position-relative has-icon-left mb-4">
            <input type="text" name="username" class="form-control form-control-xl" placeholder="Username" required>
            <div class="form-control-icon"><i class="bi bi-person"></i></div>
          </div>

          <div class="form-group position-relative has-icon-left mb-4">
            <input type="password" name="password" class="form-control form-control-xl" placeholder="Password" required>
            <div class="form-control-icon"><i class="bi bi-shield-lock"></i></div>
          </div>

          <div class="form-group position-relative has-icon-left mb-4">
            <input type="password" name="confirm_password" class="form-control form-control-xl" placeholder="Confirm Password" required>
            <div class="form-control-icon"><i class="bi bi-shield-lock"></i></div>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5" name="register">Sign Up</button>
        </form>

        <div class="text-center mt-5 text-lg fs-4">
          <p class='text-gray-600'>Already have an account? <a href="auth-login.html" class="font-bold">Log in</a>.</p>
        </div>
      </div>
    </div>

    <div class="col-lg-7 d-none d-lg-block">
      <div id="auth-right"></div>
    </div>
  </div>
</div>
