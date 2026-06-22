<?php
require_once 'config.php';

// Proteksi Halaman: Pastikan user login dan memiliki akses Creator/Admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='alert error'>Akses Ditolak: Hanya Creator yang dapat menulis Devlog.</div>";
    header("Location: index.php");
    exit();
}

// [MODIFIKASI] Prioritaskan tangkapan ID dari POST, lalu jadikan GET sebagai fallback
$id_game = isset($_POST['id_game']) ? (int)$_POST['id_game'] : (isset($_GET['id_game']) ? (int)$_GET['id_game'] : 0);
$id_user = (int)$_SESSION['user_id'];

// Eksekusi pemeriksaan kepemilikan ke database
$cek_game = $conn->query("SELECT judul FROM gameproject WHERE id_game = $id_game AND id_user = $id_user");

// [MODIFIKASI] Pastikan menangkap kegagalan query secara absolut (menghindari error log jika DB terputus)
if ((!$cek_game || $cek_game->num_rows == 0) && $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='alert error'>Sistem: Anda tidak memiliki otoritas untuk memodifikasi devlog pada proyek ini. (Debug ID: $id_game)</div>";
    header("Location: index.php");
    exit();
}

$game = $cek_game->fetch_assoc();

// Logika Input Devlog
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_devlog'])) {
    $judul_artikel = $conn->real_escape_string($_POST['judul_artikel']);
    $konten = $conn->real_escape_string($_POST['konten']);
    
    $sql = "INSERT INTO devlogarticle (id_game, judul_artikel, konten) VALUES ($id_game, '$judul_artikel', '$konten')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "<div class='alert success'>Devlog berhasil dipublikasikan!</div>";
        header("Location: game_detail.php?id=" . $id_game);
        exit();
    } else {
        $_SESSION['message'] = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}

include 'header.php';
?>

<h1>Tulis Update Devlog</h1>
<h3 class="section-title">Game: <?php echo htmlspecialchars($game['judul']); ?></h3>

<div class="wireframe-container">
    <form action="" method="POST">
        <div class="form-group">
            <label for="judul_artikel">Judul Update / Devlog</label>
            <input type="text" id="judul_artikel" name="judul_artikel" required placeholder="Misal: Update v1.2 - Penambahan Bos Baru!">
        </div>
        
        <div class="form-group">
            <label for="konten">Isi Devlog</label>
            <textarea id="konten" name="konten" rows="8" required placeholder="Ceritakan progres pengembangan game Anda di sini..."></textarea>
        </div>
        
        <button type="submit" name="submit_devlog">Publikasikan Devlog</button>
        <a href="game_detail.php?id=<?php echo $id_game; ?>" class="btn-detail" style="background-color: #ccc; color: #000; margin-left: 10px;">Batal</a>
    </form>
    <div class="wireframe-container">
    <form action="" method="POST">
        <input type="hidden" name="id_game" value="<?php echo $id_game; ?>">

        <div class="form-group">
            <label for="judul_artikel">Judul Update / Devlog</label>
            <input type="text" id="judul_artikel" name="judul_artikel" required placeholder="Misal: Update v1.2 - Penambahan Sistem Combo">
        </div>
</div>

<?php include 'footer.php'; ?>