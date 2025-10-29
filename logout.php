<?php
session_start();

// hapus semua session
$_SESSION = [];
session_unset();
session_destroy();

header("Location: index.php");
exit;

?>










