<?php 
require_once 'config.php';
include 'header.php'; 

// --- LOGIKA PEMROSESAN KOMENTAR ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_komentar'])) {
    if (isset($_SESSION['user_id'])) {
        $isi_komentar = $conn->real_escape_string($_POST['isi_komentar']);
        $id_user_komentar = (int)$_SESSION['user_id'];
        $id_game_komentar = (int)$_POST['id_game_komentar']; // Diambil dari hidden input

        $sql_insert = "INSERT INTO komentar (id_user, id_game, isi_komentar) VALUES ($id_user_komentar, $id_game_komentar, '$isi_komentar')";
        if ($conn->query($sql_insert)) {
            $_SESSION['message'] = "<div class='alert success'>Komentar berhasil ditambahkan!</div>";
            // Refresh halaman untuk memuat komentar baru
            header("Location: game_detail.php?id=" . $id_game_komentar);
            exit();
        } else {
            $_SESSION['message'] = "<div class='alert error'>Gagal mengirim komentar: " . $conn->error . "</div>";
        }
    } else {
        $_SESSION['message'] = "<div class='alert error'>Anda harus login untuk berkomentar.</div>";
    }
}

$id_game = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM GameProject WHERE id_game = $id_game AND status = 'Published'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $game = $result->fetch_assoc();
    $update_view = "UPDATE gameproject SET jumlah_view = jumlah_view + 1 WHERE id_game = $id_game";
    $conn->query($update_view);
?>
    <div style="width: 100%; height: 300px; background-color: #ccc; border: 2px solid #000; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
        <h2>[ GAMBAR COVER / TRAILER ]</h2>
    </div>
    
    <h1 style="margin-bottom: 5px;"><?php echo $game['judul']; ?></h1>
    <p style="font-weight: bold; color: #555;">Genre: <?php echo $game['genre']; ?> | Diunggah: <?php echo $game['tanggal_unggah']; ?></p>
    
    <div style="border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 20px 0; margin: 20px 0;">
        <h3>Deskripsi:</h3>
        <p><?php echo nl2br($game['deskripsi']); ?></p>
    </div>

    <a href="download.php?id=<?php echo $game['id_game']; ?>" style="display: block; background-color: #000; color: #fff; text-align: center; text-decoration: none; font-weight: bold; width: 100%; padding: 15px; font-size: 18px; box-sizing: border-box; border: 2px solid #000; transition: background-color 0.2s;">
        DOWNLOAD GAME (<?php echo round($game['ukuran_file'], 2); ?> MB)
    </a>
    
    <div style="margin-top: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000; padding-bottom: 10px;">
            <h2 style="border: none; padding: 0; margin: 0;">Devlog & Update</h2>
            
            <?php 
            // Tampilkan tombol "Tulis Devlog" HANYA jika user yang login adalah pemilik game ini
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $game['id_user']) {
                echo "<a href='tambah_devlog.php?id_game=".$game['id_game']."' class='btn-detail' style='background-color:#fff; color:#000;'>+ Tulis Update Baru</a>";
            }
            ?>
        </div>

        <div style="margin-top: 20px;">
            <?php
            // Mengambil data devlog dari database berdasarkan id_game
            $sql_devlog = "SELECT * FROM devlogarticle WHERE id_game = $id_game ORDER BY tanggal_publikasi DESC";
            $result_devlog = $conn->query($sql_devlog);

            if ($result_devlog && $result_devlog->num_rows > 0) {
                while($log = $result_devlog->fetch_assoc()) {
                    // Tampilan per kotak artikel devlog
                    echo "
                    <div style='background-color: #f9f9f9; border: 2px solid #666; padding: 15px; margin-bottom: 20px;'>
                        <h3 style='margin-top: 0; margin-bottom: 5px; border: none;'>" . htmlspecialchars($log['judul_artikel']) . "</h3>
                        <p style='font-size: 12px; color: #555; margin-bottom: 15px;'>Dipublikasikan pada: " . date('d F Y, H:i', strtotime($log['tanggal_publikasi'])) . "</p>
                        <div style='line-height: 1.6;'>
                            " . nl2br(htmlspecialchars($log['konten'])) . "
                        </div>
                    </div>";
                }
            } else {
                echo "<p style='color: #666; font-style: italic;'>Kreator belum membagikan catatan devlog untuk game ini.</p>";
            }
            ?>
        </div>
    </div>
<div style="margin-top: 50px; border-top: 3px solid #000; padding-top: 20px;">
        <h2 class="section-title">Komentar & Diskusi</h2>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="wireframe-container" style="margin-bottom: 30px; background-color: #f0f0f0;">
                <form action="" method="POST" style="margin: 0;">
                    <input type="hidden" name="id_game_komentar" value="<?php echo $game['id_game']; ?>">
                    <div class="form-group" style="margin-bottom: 10px;">
                        <textarea name="isi_komentar" rows="3" required placeholder="Tinggalkan feedback, review, atau laporkan bug ke kreator..."></textarea>
                    </div>
                    <button type="submit" name="submit_komentar" style="padding: 10px 20px; font-size: 14px;">Kirim Komentar</button>
                </form>
            </div>
        <?php else: ?>
            <div class="wireframe-container" style="margin-bottom: 30px; text-align: center;">
                <p>Silakan <a href="login.php" style="color: #000; font-weight: bold;">Login</a> untuk ikut berdiskusi dan memberikan feedback.</p>
            </div>
        <?php endif; ?>

        <div class="komentar-list">
            <?php
            // Query mengambil komentar beserta nama user dengan JOIN
            $sql_komentar = "SELECT k.*, u.username, u.role FROM komentar k JOIN user u ON k.id_user = u.id_user WHERE k.id_game = $id_game ORDER BY k.tanggal_post DESC";
            $res_komentar = $conn->query($sql_komentar);

            if($res_komentar && $res_komentar->num_rows > 0) {
                while($komen = $res_komentar->fetch_assoc()) {
                    // Beri label khusus jika yang berkomentar adalah Creator platform
                    $badge = ($komen['role'] == 'Creator') ? " <span style='background-color:#000; color:#fff; font-size:10px; padding:2px 5px;'>CREATOR</span>" : "";
                    
                    // Beri label khusus jika yang berkomentar adalah pemilik game itu sendiri
                    if ($komen['id_user'] == $game['id_user']) {
                        $badge = " <span style='background-color:#555; color:#fff; font-size:10px; padding:2px 5px;'>DEVELOPER</span>";
                    }

                    echo "<div style='border: 1px solid #ccc; background-color: #fff; padding: 15px; margin-bottom: 10px;'>";
                    echo "<div style='margin-bottom: 5px;'><strong style='font-size:16px;'>" . htmlspecialchars($komen['username']) . "</strong>" . $badge . " <span style='font-size:12px; color:#888; float:right;'>" . date('d M Y, H:i', strtotime($komen['tanggal_post'])) . "</span></div>";
                    echo "<div style='color: #333; line-height: 1.5;'>" . nl2br(htmlspecialchars($komen['isi_komentar'])) . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: #666; font-style: italic; text-align: center;'>Belum ada diskusi. Jadilah pemain pertama yang memberikan ulasan!</p>";
            }
            ?>
        </div>
    </div>
    
<?php 
} else {
    echo "<div class='alert error'>Game tidak ditemukan atau belum dipublikasikan.</div>";
}
include 'footer.php'; 
?>