<?php
session_start();
require_once('../config/connect.php');

// ambil reports sesuai users yang sedang login
$result = $conn->query("SELECT * FROM reports WHERE users_id = {$_SESSION['user_id']}");
$reports = $result->fetch_all(MYSQLI_ASSOC);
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
        <h3>Pengaduan</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-lg">
                        <thead>
                            <tr>
                                <th>judul</th>
                                <th>foto</th>
                                <th>isi</th>
                                <th>status</th>
                                <th>respons</th>
                            </tr>
                        </thead>
                        <?php foreach ($reports as $r): ?>
                        <tr>
                            <td><?= $r['title'] ?></td>
                            <td class="text-bold-500">
                                <img src="../uploads/<?= $r['image'] ?>" alt="" width="100">
                            </td>
                            <td class="text-bold-500"><?= $r['description'] ?></td>
                            <td>
                                <div>
                                    <span class="badge bg-warning"><?= $r['status']; ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'responded'): ?>
                                <a href="report-response.php?reports_id=<?= $r['id'] ?>" class="btn btn-success">VIEW RESPONSE</a>   
                                <?php else: ?> 
                                    <span class = "text-muted">belum ada respon</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <?php include('../includes/footer.php'); ?>
</div>

</body>
</html>
