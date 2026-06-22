<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['publish'])) {
    $judul = $conn->real_escape_string($_POST['judul']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    
    // Informasi File
    $file_build = $_FILES['file_build']['name'];
    $ukuran_file = $_FILES['file_build']['size'] / 1024 / 1024; // MB
    
    // Simulasi ID User
    $id_user = (int)$_SESSION['user_id'];
    $tanggal_unggah = date('Y-m-d');

    $sql = "INSERT INTO GameProject (id_user, judul, genre, deskripsi, file_build_url, ukuran_file, tanggal_unggah, status) 
            VALUES ('$id_user', '$judul', '$genre', '$deskripsi', '$file_build', '$ukuran_file', '$tanggal_unggah', 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "<div class='alert success'>[SYSTEM] Upload Berhasil! Game '$judul' PENDING untuk dimoderasi.</div>";
    } else {
        $_SESSION['message'] = "<div class='alert error'>[SYSTEM] Error: " . $conn->error . "</div>";
    }

    header("Location: " . BASE_URL . "upload.php");
    exit();
} else {
    header("Location: " . BASE_URL . "upload.php");
    exit();
}
?>