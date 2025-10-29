<?php
$nama = $_SESSION['username'] ?? 'Guest';
$role = $_SESSION['role'] ?? 'guest';

$dashboardLink = ($role === 'admin') ? 'admin/dashboard.php' : 'users/dashboard.php';

?>

<header class="mb-5">
                <div class="header-top">
                    <div class="container">
                        <div class="avatar avatar-md2">
                            <a href="index.php"><img src="./assets/img/gabut.png" alt="Logo"></a>
                            <div class ="ms-3">
                                <h2 class="">E-REPORTS</h2>
                            </div>
                        </div>
                        
                        <div class="header-top-right">

                            <div class="dropdown">
                                <a href="#" id="topbarUserDropdown" class="user-dropdown d-flex align-items-center dropend dropdown-toggle " data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="avatar avatar-md2" >
                                        <img src="./assets/mazer/compiled/jpg/1.jpg" alt="Avatar">
                                    </div>
                                    <div class="text">
                                        <h6 class="user-dropdown-name"> <?php echo $nama; ?> </h6>
                                        <p class="user-dropdown-status text-sm text-muted"> <?php echo $role;?> </p>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="topbarUserDropdown">
                                <?php if ($role === 'guest'): ?>   
                                <li><a class="dropdown-item" href="login.php">login</a></li>
                                 <li><hr class="dropdown-divider"></li>
                                  <li><a class="dropdown-item" href="register.php">register</a></li>
                                <?php else: ?>
                                <li><a class="dropdown-item" href="<?php echo $dashboardLink; ?>">My dashboard</a></li>
                                 <li><hr class="dropdown-divider"></li>
                                  <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                <?php endif; ?>
                                </ul>
                            </div>

                            <!-- Burger button responsive -->
                            <a href="#" class="burger-btn d-block d-xl-none">
                                <i class="bi bi-justify fs-3"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <nav class="main-navbar">
                    <div class="container">
                        <ul>
                            <li
                                class="menu-item  ">
                                <a href="index.php" class='menu-link'>
                                    <span><i class="bi bi-grid-fill"></i> home</span>
                                </a>
                            </li>
                            
                            <li
                                class="menu-item  ">
                                <a href="about.php" class='menu-link'>
                                    <span><i class="bi bi-info-circle-fill"></i> about</span>
                                </a>
                            </li>
                            
                            <li
                                class="menu-item  ">
                                <a href="service.php" class='menu-link'>
                                    <span><i class="bi bi-gear-fill"></i> services</span>
                                </a>
                            </li>
                            
                            
                            
 
                            
                        </ul>
                    </div>
                </nav>

            </header>