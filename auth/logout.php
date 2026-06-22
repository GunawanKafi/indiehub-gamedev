<?php
// logout.php
require_once '../includes/config.php';
session_unset();
session_destroy();

// Mulai sesi baru hanya untuk mengirim pesan
session_start();
$_SESSION['message'] = "<div class='alert success'>Anda berhasil logout.</div>";

header("Location: " . BASE_URL . "index.php");
exit();
?>