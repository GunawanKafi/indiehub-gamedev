<?php
require_once 'includes/config.php';

// Proteksi Halaman: Pastikan user login dan memiliki akses Creator/Admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Akses Ditolak: Hanya Creator yang dapat menulis Devlog.</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

// [MODIFIKASI] Prioritaskan tangkapan ID dari POST, lalu jadikan GET sebagai fallback
$id_game = isset($_POST['id_game']) ? (int)$_POST['id_game'] : (isset($_GET['id_game']) ? (int)$_GET['id_game'] : 0);
$id_user = (int)$_SESSION['user_id'];

// Eksekusi pemeriksaan kepemilikan ke database
$cek_game = $conn->query("SELECT judul FROM gameproject WHERE id_game = $id_game AND id_user = $id_user");

// [MODIFIKASI] Pastikan menangkap kegagalan query secara absolut (menghindari error log jika DB terputus)
if ((!$cek_game || $cek_game->num_rows == 0) && $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Sistem: Anda tidak memiliki otoritas untuk memodifikasi devlog pada proyek ini. (Debug ID: $id_game)</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

$game = $cek_game->fetch_assoc();

// Logika Input Devlog
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_devlog'])) {
    $judul_artikel = $conn->real_escape_string($_POST['judul_artikel']);
    $konten = $conn->real_escape_string($_POST['konten']);
    
    $sql = "INSERT INTO devlogarticle (id_game, judul_artikel, konten) VALUES ($id_game, '$judul_artikel', '$konten')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>Devlog berhasil dipublikasikan!</div>";
        header("Location: " . BASE_URL . "game_detail.php?id=" . $id_game);
        exit();
    } else {
        $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Error: " . $conn->error . "</div>";
    }
}

include BASE_PATH . 'includes/header.php';
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Tulis Update Devlog</h1>
<h3 class="border-l-[5px] border-black pl-2 sm:pl-3 bg-gray-200 inline-block pr-4 py-1 text-base sm:text-lg font-bold">Game: <?php echo htmlspecialchars($game['judul']); ?></h3>

<div class="max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg mt-4">
    <form action="" method="POST">
        <input type="hidden" name="id_game" value="<?php echo $id_game; ?>">
        <div class="mb-5">
            <label for="judul_artikel" class="block font-bold mb-1">Judul Update / Devlog</label>
            <input type="text" id="judul_artikel" name="judul_artikel" required placeholder="Misal: Update v1.2 - Penambahan Bos Baru!" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        
        <div class="mb-5">
            <label for="konten" class="block font-bold mb-1">Isi Devlog</label>
            <textarea id="konten" name="konten" rows="8" required placeholder="Ceritakan progres pengembangan game Anda di sini..." class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono"></textarea>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
            <button type="submit" name="submit_devlog" class="bg-black text-white px-5 py-3 border-none text-base font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Publikasikan Devlog</button>
            <a href="<?php echo BASE_URL; ?>game_detail.php?id=<?php echo $id_game; ?>" class="inline-block bg-gray-300 text-black no-underline px-4 py-3 text-base border border-black text-center hover:bg-gray-400 transition-colors">Batal</a>
        </div>
    </form>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>