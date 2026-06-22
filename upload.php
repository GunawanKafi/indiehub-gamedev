<?php 
// upload.php
require_once 'includes/config.php';

// CEK HAK AKSES
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Akses Ditolak: Hanya Creator yang dapat mengakses halaman Upload.</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

$id_user = (int)$_SESSION['user_id'];
$cek_studio = $conn->query("SELECT id_studio FROM studioprofile WHERE id_user = $id_user");

if ($cek_studio && $cek_studio->num_rows == 0) {
    // Jika belum punya profil, tolak akses dan lempar ke halaman pembuatan profil
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>[SISTEM] Anda wajib mendirikan Profil Studio terlebih dahulu sebelum merilis game perdana Anda.</div>";
    header("Location: " . BASE_URL . "edit_profil.php");
    exit();
}

include BASE_PATH . 'includes/header.php'; 
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Dashboard Creator</h1>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<h2 class="text-xl sm:text-2xl font-bold mt-6">Upload Game Baru</h2>
<form action="<?php echo BASE_URL; ?>upload_process.php" method="POST" enctype="multipart/form-data" id="uploadForm" class="mt-4">
    <div class="mb-5">
        <label for="judul" class="block font-bold mb-1">Judul Game</label>
        <input type="text" id="judul" name="judul" required placeholder="Masukkan judul game..." class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
    </div>

    <div class="mb-5">
        <label for="genre" class="block font-bold mb-1">Genre</label>
        <select id="genre" name="genre" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
            <option value="RPG">RPG</option>
            <option value="Platformer">Platformer</option>
            <option value="Action">Action</option>
            <option value="Puzzle">Puzzle</option>
        </select>
    </div>

    <div class="mb-5">
        <label for="deskripsi" class="block font-bold mb-1">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Ceritakan tentang game ini..." class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono"></textarea>
    </div>

    <div class="mb-5">
        <label for="cover_image" class="block font-bold mb-1">Cover Image (.jpg/.png)</label>
        <input type="file" id="cover_image" name="cover_image" accept=".jpg,.png" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
    </div>

    <div class="mb-5">
        <label for="file_build" class="block font-bold mb-1">File Build Game (.zip/.rar) - Max 100MB</label>
        <input type="file" id="file_build" name="file_build" accept=".zip,.rar" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
    </div>

    <button type="submit" name="publish" id="btnPublish" class="w-full sm:w-auto bg-black text-white px-5 py-3 border-none text-base font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Publish Game</button>
</form>

<?php include BASE_PATH . 'includes/footer.php'; ?>