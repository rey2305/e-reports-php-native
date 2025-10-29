<?php
session_start();
require '../config/connect.php';
// konfigurasi untuk pagination
$limit = 5; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

// fitur search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';

if (!empty($search)) {
    $safe_search = $conn->real_escape_string($search);
    $where = "WHERE guest_name LIKE '%$safe_search%' OR title LIKE '%$safe_search%'";

}
// hitung total data untuk pagination
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM reports $where");
$totalRow = $totalResult->fetch_assoc();
$total_reports = $totalRow['total'];
$total_pages = ceil($total_reports / $limit);

// 





$result = $conn->query("SELECT * FROM reports $where ORDER BY id DESC LIMIT $start, $limit");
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
                    <div class="card-header">
                        <h4 class="card-title"></h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                            <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, judul, atau isi..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            </form>  
                        </div>

                            <p class="card-text">
                            </p>
                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>nama</th>
                                            <th>tittle</th>
                                            <th>image</th>
                                            <th>description</th>
                                            <th>status</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($reports)) :?>
                                        <tr>
                                            <td colspan="6" class="text-center">no reports found.</td>
                                        </tr>
                                        <?php elseif (!empty($reports)) : ?>
                                    <?php foreach ($reports as $r): ?>       
                                    <tr>
                                            <td class="text-bold-500"><?= $r['guest_name'] ?></td>
                                            <td><?= $r['title'] ?></td>
                                            
                                            <td class="text-bold-500">
                                                <img src="../uploads/<?= $r['image'] ?>" alt="" width="100">
                                            </td>
                                            
                                            <td class="text-bold-500"><?= $r['description'] ?></td>
                                            <td>

                                                <div>
                                                    <span class ="badge bg-warning"><?= $r['status']; ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="report-response.php?reports.id=<?= $r['id'] ?>" class="btn btn-danger">RESPONSE</a>
                                            </td>
                                        
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                             <!-- Pagination -->
                              <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation">
              <ul class="pagination justify-content-center mt-4">
                <?php if ($page > 1): ?>
             <li class="page-item">
             <a class="page-link" href="?page =<?= $page -1; ?>urlencode($search);?>">Previous</a>
             </li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
             <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
               <a class="page-link" href="?page=<?= $i  ?>urlencode($search);?>">  <?= $i ; ?></a>
             </li>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
             <li class="page-item">
        <a class="page-link" href="?page=<?= $page + 1; ?>urlencode($search);?>">Next</a>
            </li>
                <?php endif; ?>
         </ul>
        </nav>
        <?php endif; ?>

                        </div>
                    </div>
                </div>
    </section>
</div>

           <?php
    include('../includes/footer.php');
           ?>

</body>

</html>