<?php
require_once 'includes/config.php';

// Proteksi Halaman: Hanya Creator atau Admin yang bisa membuat profil studio
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Akses Ditolak: Hanya Creator yang dapat mengakses halaman ini.</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

$id_user = (int)$_SESSION['user_id'];
$nama_studio = "";
$deskripsi = "";
$logo_url = "";
$is_update = false;

// Cek apakah profil studio untuk user ini sudah ada di database
$cek_sql = "SELECT * FROM studioprofile WHERE id_user = $id_user";
$cek_result = $conn->query($cek_sql);

if ($cek_result && $cek_result->num_rows > 0) {
    $row = $cek_result->fetch_assoc();
    $nama_studio = htmlspecialchars($row['nama_studio']);
    $deskripsi = htmlspecialchars($row['deskripsi']);
    $logo_url = htmlspecialchars($row['logo_url']);
    $is_update = true; // Flag penanda ini adalah proses update
}

// Logika Pemrosesan Form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_profil'])) {
    $nama_studio_post = $conn->real_escape_string($_POST['nama_studio']);
    $deskripsi_post = $conn->real_escape_string($_POST['deskripsi']);
    
    // Logika sederhana untuk file upload (Prototipe)
    $logo_url_post = isset($_FILES['logo']['name']) && $_FILES['logo']['name'] != '' ? $conn->real_escape_string($_FILES['logo']['name']) : $logo_url;

    if ($is_update) {
        $sql = "UPDATE studioprofile SET nama_studio = '$nama_studio_post', deskripsi = '$deskripsi_post', logo_url = '$logo_url_post' WHERE id_user = $id_user";
    } else {
        $sql = "INSERT INTO studioprofile (id_user, nama_studio, deskripsi, logo_url) VALUES ($id_user, '$nama_studio_post', '$deskripsi_post', '$logo_url_post')";
    }

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>Profil Studio berhasil disimpan!</div>";
        header("Location: " . BASE_URL . "profil_studio.php?id=" . $id_user);
        exit();
    } else {
        $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Error: " . $conn->error . "</div>";
    }
}

include BASE_PATH . 'includes/header.php';
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Pengaturan Profil Studio</h1>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-5">
            <label for="nama_studio" class="block font-bold mb-1">Nama Studio</label>
            <input type="text" id="nama_studio" name="nama_studio" value="<?php echo $nama_studio; ?>" required placeholder="Masukkan nama studio indie Anda..." class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <div class="mb-5">
            <label for="deskripsi" class="block font-bold mb-1">Deskripsi Studio / Visi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Ceritakan fokus studio Anda (misal: Fokus pada game pixel art RPG)" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono"><?php echo $deskripsi; ?></textarea>
        </div>
        <div class="mb-5">
            <label for="logo" class="block font-bold mb-1">Logo Studio (Opsional)</label>
            <input type="file" id="logo" name="logo" accept=".jpg,.png" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
            <?php if($logo_url): ?>
                <p class="text-xs text-gray-500 mt-1">Logo saat ini: <?php echo $logo_url; ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" name="simpan_profil" class="w-full sm:w-auto bg-black text-white px-5 py-3 border-none text-base font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Simpan Profil</button>
    </form>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>