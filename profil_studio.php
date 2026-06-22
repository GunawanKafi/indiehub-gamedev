<?php
require_once 'config.php';
include 'header.php';

// Ambil ID dari URL (untuk melihat profil orang lain) atau dari Session (untuk melihat profil sendiri)
$id_user_target = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

if ($id_user_target == 0) {
    echo "<div class='alert error'>Sistem: Profil tidak ditemukan atau Anda belum login.</div>";
    include 'footer.php';
    exit();
}

$sql_studio = "SELECT * FROM studioprofile WHERE id_user = $id_user_target";
$result = $conn->query($sql_studio);

if ($result && $result->num_rows > 0) {
    $studio = $result->fetch_assoc();
    
    // Header Profil
    echo "<div class='wireframe-container' style='text-align: center;'>";
    if ($studio['logo_url']) {
        echo "<div class='cover-placeholder' style='width: 150px; height: 150px; border-radius: 50%; margin: 0 auto 20px;'>Logo: " . $studio['logo_url'] . "</div>";
    } else {
        echo "<div class='cover-placeholder' style='width: 150px; height: 150px; border-radius: 50%; margin: 0 auto 20px;'>No Logo</div>";
    }
    
    echo "<h1 style='border:none; padding:0; margin:0;'>" . htmlspecialchars($studio['nama_studio']) . "</h1>";
    // Gunakan null coalescing operator (??) atau pengecekan variabel sebagai fallback
    $skor_kepercayaan = isset($studio['trust_score']) ? $studio['trust_score'] : 0;
    echo "<p style='color: #666; font-size: 14px;'>Trust Score: <strong>" . $skor_kepercayaan . "</strong></p>";
    echo "<div style='border-top: 1px dashed #000; margin: 20px 0; padding-top: 20px; text-align: left;'>";
    echo "<p>" . nl2br(htmlspecialchars($studio['deskripsi'])) . "</p>";
    echo "</div>";
    
    // Tombol Edit (Hanya muncul jika user sedang melihat profilnya sendiri)
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id_user_target) {
        echo "<a href='edit_profil.php' class='btn-detail' style='background-color:#fff; color:#000;'>Edit Profil Studio</a>";
    }
    echo "</div>";

    // Katalog Game Studio
    echo "<h2 class='section-title'>Katalog Game (".htmlspecialchars($studio['nama_studio']).")</h2>";
    echo "<div class='game-grid'>";
    
    // Tarik hanya game dengan status Published dari user ini
    $sql_games = "SELECT * FROM gameproject WHERE id_user = $id_user_target AND status = 'Published'";
    $result_games = $conn->query($sql_games);

    if ($result_games && $result_games->num_rows > 0) {
        while($row = $result_games->fetch_assoc()) {
            echo "
            <div class='game-card'>
                <div class='cover-placeholder'>Cover: ".$row['judul']."</div>
                <h3>".$row['judul']."</h3>
                <p class='genre'>[ ".$row['genre']." ]</p>
                <a href='game_detail.php?id=".$row['id_game']."' class='btn-detail'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p>Studio ini belum mempublikasikan game apapun ke publik.</p>";
    }
    echo "</div>";

} else {
    // Jika data tidak ditemukan di database
    echo "<div class='alert error'>Profil studio belum dibuat atau tidak ditemukan.</div>";
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id_user_target && ($_SESSION['role'] == 'Creator' || $_SESSION['role'] == 'Admin')) {
        echo "<a href='edit_profil.php' class='btn-detail'>Buat Profil Studio Sekarang</a>";
    }
}

include 'footer.php';
?>