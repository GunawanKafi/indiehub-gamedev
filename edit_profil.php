<?php
require_once 'config.php';

// Proteksi Halaman: Hanya Creator atau Admin yang bisa membuat profil studio
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'Creator' && $_SESSION['role'] != 'Admin')) {
    $_SESSION['message'] = "<div class='alert error'>Akses Ditolak: Hanya Creator yang dapat mengakses halaman ini.</div>";
    header("Location: index.php");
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
        $_SESSION['message'] = "<div class='alert success'>Profil Studio berhasil disimpan!</div>";
        header("Location: profil_studio.php?id=" . $id_user);
        exit();
    } else {
        $_SESSION['message'] = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}

include 'header.php';
?>

<h1>Pengaturan Profil Studio</h1>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="wireframe-container">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama_studio">Nama Studio</label>
            <input type="text" id="nama_studio" name="nama_studio" value="<?php echo $nama_studio; ?>" required placeholder="Masukkan nama studio indie Anda...">
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi Studio / Visi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Ceritakan fokus studio Anda (misal: Fokus pada game pixel art RPG)"><?php echo $deskripsi; ?></textarea>
        </div>
        <div class="form-group">
            <label for="logo">Logo Studio (Opsional)</label>
            <input type="file" id="logo" name="logo" accept=".jpg,.png">
            <?php if($logo_url): ?>
                <p style="font-size: 12px; color: #666;">Logo saat ini: <?php echo $logo_url; ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" name="simpan_profil">Simpan Profil</button>
    </form>
</div>

<?php include 'footer.php'; ?>