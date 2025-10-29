<?php
session_start();
require_once('../config/connect.php');

$id = $_GET['reports_id'];
$query = "SELECT r.id, r.title, r.description, r.image, r.status, res.response
FROM reports r
LEFT JOIN response res ON r.id = res.reports_id
WHERE r.id = $id AND r.users_id = {$_SESSION['user_id']}";

$result = $conn->query($query);
$report = $result->fetch_assoc();





?>
<?php
include('../includes/head-dashboard.php');
include('../includes/sidebar.php');
?>

</div>
</div>
</div>

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Response Pengaduan</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="card">
                <div class="card-header">
                    <h4><?= htmlspecialchars($report['title']);?></h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h4>foto</h4>
                        <img src="../uploads/<?= htmlspecialchars($report['image']);?>" alt="" width="200">
                       <div class="mb-3">
                        <h4>isi laporan</h4>
                        <p><?= htmlspecialchars($report['description']);?></p>
                       </div>
                       <hr>
                       <h3>respon admin</h3>
                          <div class="alert alert-success">
                            <p><?= htmlspecialchars($report['response']);?></p>
                          </div>
                          <a href="reports.php" class="btn btn-secondary mt-3">kembali ke pengaduan</a>
                    </div>
                    
                </div>
            </div>
</div>
















 <?php include('../includes/footer.php'); ?>