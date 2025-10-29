<?php
require '../config/connect.php';
session_start();

// Ambil keyword pencarian dari URL (kalau ada)
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';

if (!empty($search)) {
    $safe_search = $conn->real_escape_string($search);
    $where = "WHERE nama LIKE '%$safe_search%' OR email LIKE '%$safe_search%'";
}

// Ambil data user (dengan atau tanpa pencarian)
$query = "SELECT * FROM users $where ORDER BY id DESC";
$result = $conn->query($query);
$users = $result->fetch_all(MYSQLI_ASSOC);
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
        <h3>Users</h3>
    </div> 

    <div class="page-content"> 
        <section class="row">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- Form search -->
                        <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                            <input type="text" name="search" class="form-control me-2" 
                                   placeholder="Cari nama atau email..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary">Cari</button>
                        </form>

                        <!-- Tabel user -->
                        <div class="table-responsive">
                            <table class="table table-lg">
                                <thead>
                                    <tr>
                                        <th>NAMA</th>
                                        <th>EMAIL</th>
                                        <th>ROLE</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($users)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada user ditemukan.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($users as $u): ?>    
                                        <tr>
                                            <td class="text-bold-500"><?= htmlspecialchars($u['nama']); ?></td>
                                            <td><?= htmlspecialchars($u['email']); ?></td>
                                            <td class="text-bold-500"><?= htmlspecialchars($u['role']); ?></td>
                                            <td>
                                                <a href="user-delete.php?id=<?= $u['id'] ?>" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Yakin mau hapus user ini?');">
                                                   DELETE
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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
