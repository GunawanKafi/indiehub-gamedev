<?php
// header.php
// Pastikan config.php sudah dipanggil sebelum header.php di file utama
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : '';
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndieHub - Prototipe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">IndieHub</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            
            <?php if($user_role == 'Creator' || $user_role == 'Admin'): ?>
                <li><a href="upload.php">Upload Game</a></li>
            <?php endif; ?>

            <?php if($user_role == 'Admin'): ?>
                <li><a href="admin.php">Dashboard Admin</a></li>
            <?php endif; ?>

            <?php if($is_logged_in): ?>
                <?php 
                // Logika penentuan link profil secara dinamis berdasarkan role
                $profile_link = "#";
                if ($user_role == 'Creator' || $user_role == 'Admin') {
                    $profile_link = "profil_studio.php";
                }
                ?>
                <li><a href="<?php echo $profile_link; ?>">[ <?php echo $username; ?> - <?php echo $user_role; ?> ]</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login / Daftar</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container">