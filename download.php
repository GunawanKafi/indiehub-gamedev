<?php
require_once 'includes/config.php';

if (isset($_GET['id'])) {
    $id_game = (int)$_GET['id'];
    
    // Tarik data game dari database
    $sql = "SELECT file_build_url, judul FROM gameproject WHERE id_game = $id_game AND status = 'Published'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $game = $result->fetch_assoc();
        $file_url = $game['file_build_url'];
        
        // --- SISTEM PELACAKAN DOWNLOAD ---
        // Increment jumlah download
        $update_sql = "UPDATE gameproject SET jumlah_download = jumlah_download + 1 WHERE id_game = $id_game";
        $conn->query($update_sql);
        
        // Eksekusi pengunduhan (Redirect ke file asli)
        // Pastikan path folder sesuai dengan tempat Anda menyimpan file upload
        header("Location: " . $file_url);
        exit();
    } else {
        echo "<script>alert('Sistem: Game tidak ditemukan atau belum dipublikasikan.'); window.location.href='" . BASE_URL . "index.php';</script>";
    }
} else {
    echo "<script>alert('Sistem: ID Game tidak valid.'); window.location.href='" . BASE_URL . "index.php';</script>";
}
?>