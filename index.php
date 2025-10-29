<?php
session_start();
require 'config/connect.php';

// ambil data jumlah user
$count_user = $conn->query("SELECT COUNT(*) AS total_users FROM users")->fetch_assoc()['total_users'];
// ambil jumlah semua laporan
$count_reports = $conn->query("SELECT COUNT(*) AS total_reports FROM reports")->fetch_assoc()['total_reports'];
// hitung data laporan dengan status 'sent' dan 'in process'
$count_reports_process = $conn->query("SELECT COUNT(*) AS total_reports_process FROM reports WHERE status IN ('sent','process')")->fetch_assoc()['total_reports_process'];
// hitung data laporan dengan status 'responded'
$count_reports_responded = $conn->query("SELECT COUNT(*) AS total_reports_responded FROM reports WHERE status = 'responded'")->fetch_assoc()['total_reports_responded'];



// ✅ Cek apakah user sudah login
$isloggedIn = isset($_SESSION['login']);
$user_id = $isloggedIn ? $_SESSION['user_id'] : null;
$nama_user = $isloggedIn ? $_SESSION['username'] : '';


// Proses form submit
if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama'] ?: $nama_user);
    $judul = htmlspecialchars($_POST['judul']);
    $isi = htmlspecialchars($_POST['isi']);

    // Cek upload foto
    if (empty($_FILES['foto']['name'])) {
        echo "<script>alert('Foto harus diisi!');</script>";
    } else {
        $foto = $_FILES['foto']['name'];
        $temp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

        // Validasi format gambar
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('Yang Anda upload bukan gambar!');</script>";
        } else {
            // Bikin nama unik file
            $uniq_baru = uniqid() . '.' . $ext;

            // Pastikan folder uploads ada
            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }

            // Pindahin file ke folder uploads
            move_uploaded_file($temp, 'uploads/' . $uniq_baru);

            // Masukkan data ke database
            $stmt = $conn->prepare("INSERT INTO reports (users_id, guest_name, title, image, description, status) VALUES (?, ?, ?, ?, ?, 'sent')");
            $stmt->bind_param("issss", $user_id, $nama, $judul, $uniq_baru, $isi);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo "<script>alert('Data berhasil ditambahkan!'); document.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Data gagal ditambahkan!');</script>";
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar-landing.php'; ?>

<div class="content-wrapper container">
    <div class="page-heading">
        <h3>Form Pengaduan</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-9">
                <div class="row">
                    <!-- Statistik kecil di atas -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon purple mb-2">
                                            <i class="iconly-boldShow"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">jumlah users</h6>
                                        <h6 class="font-extrabold mb-0"><?php echo $count_user;?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon blue mb-2">
                                            <i class="iconly-boldProfile"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">semua laporan</h6>
                                        <h6 class="font-extrabold mb-0"><?php echo $count_reports;?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon green mb-2">
                                            <i class="iconly-boldAdd-User"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">laporan di proses</h6>
                                        <h6 class="font-extrabold mb-0"><?php echo $count_reports_process;?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon red mb-2">
                                            <i class="iconly-boldBookmark"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold"> laporan selesai</h6>
                                        <h6 class="font-extrabold mb-0"><?php echo $count_reports_responded;?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pengaduan -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Form Pengaduan</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-md-6 col-12">
                                    <div class="card">
                                        <div class="card-content">
                                            <div class="card-body">
                                                <form class="form form-vertical" action="" method="post" enctype="multipart/form-data">
                                                    <div class="form-body">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group has-icon-left">
                                                                    <label for="username">Username</label>
                                                                    <div class="position-relative">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="username" id="username" name="nama"
                                                                            value="<?= htmlspecialchars($nama_user); ?>" <?php if ($isloggedIn) echo 'readonly'; ?> required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group has-icon-left">
                                                                    <label for="foto">Foto</label>
                                                                    <div class="position-relative">
                                                                        <input class="form-control" type="file" id="foto" name="foto" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="judul">Judul</label>
                                                                    <div class="position-relative">
                                                                        <input type="text" class="form-control"
                                                                            placeholder="judul pengaduan" id="judul" name="judul" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <label for="isi">Isi Pengaduan</label>
                                                                    <div class="position-relative">
                                                                        <textarea class="form-control" id="isi" rows="4" name="isi" required></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 d-flex justify-content-end">
                                                                <button type="submit" class="btn btn-primary me-1 mb-1" name="submit">Submit</button>
                                                                <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar kanan -->
            <div class="col-12 col-lg-3">
                <div class="card">
                    <div class="card-body py-4 px-5">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl">
                                <img src="./assets/mazer/compiled/jpg/1.jpg" alt="User">
                            </div>
                            <div class="ms-3 name">
                                <h5 class="font-bold"><?= htmlspecialchars($nama_user); ?></h5>
                                <h6 class="text-muted mb-0">
                                    <?php
                                    if ($isloggedIn) {
                                        $_SESSION['email'];
                                    } else {
                                        echo "Guest User";
                                    }
                                    ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Visitors Profile</h4>
                    </div>
                    <div class="card-body">
                        <div id="chart-visitors-profile"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
