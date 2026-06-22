<?php
// logout.php
session_start();
session_unset();
session_destroy();

// Mulai sesi baru hanya untuk mengirim pesan
session_start();
$_SESSION['message'] = "<div class='alert success'>Anda berhasil logout.</div>";

header("Location: index.php");
exit();
?>