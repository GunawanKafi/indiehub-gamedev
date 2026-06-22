<?php 
// upload.php
require_once 'config.php';

// CEK HAK AKSES
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='alert error'>Akses Ditolak: Hanya Creator yang dapat mengakses halaman Upload.</div>";
    header("Location: index.php");
    exit();
}

$id_user = (int)$_SESSION['user_id'];
$cek_studio = $conn->query("SELECT id_studio FROM studioprofile WHERE id_user = $id_user");

if ($cek_studio && $cek_studio->num_rows == 0) {
    // Jika belum punya profil, tolak akses dan lempar ke halaman pembuatan profil
    $_SESSION['message'] = "<div class='alert error'>[SISTEM] Anda wajib mendirikan Profil Studio terlebih dahulu sebelum merilis game perdana Anda.</div>";
    header("Location: edit_profil.php");
    exit();
}

include 'header.php'; 
?>

<h1>Dashboard Creator</h1>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<h2>Upload Game Baru</h2>
<form action="upload_process.php" method="POST" enctype="multipart/form-data" id="uploadForm">
    <div class="form-group">
        <label for="judul">Judul Game</label>
        <input type="text" id="judul" name="judul" required placeholder="Masukkan judul game...">
    </div>

    <div class="form-group">
        <label for="genre">Genre</label>
        <select id="genre" name="genre">
            <option value="RPG">RPG</option>
            <option value="Platformer">Platformer</option>
            <option value="Action">Action</option>
            <option value="Puzzle">Puzzle</option>
        </select>
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Ceritakan tentang game ini..."></textarea>
    </div>

    <div class="form-group">
        <label for="cover_image">Cover Image (.jpg/.png)</label>
        <input type="file" id="cover_image" name="cover_image" accept=".jpg,.png">
    </div>

    <div class="form-group">
        <label for="file_build">File Build Game (.zip/.rar) - Max 100MB</label>
        <input type="file" id="file_build" name="file_build" accept=".zip,.rar" required>
    </div>

    <button type="submit" name="publish" id="btnPublish">Publish Game</button>
</form>

<?php include 'footer.php'; ?>