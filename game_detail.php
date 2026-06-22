<?php 
require_once 'includes/config.php';
include BASE_PATH . 'includes/header.php'; 

// --- LOGIKA PEMROSESAN KOMENTAR ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_komentar'])) {
    if (isset($_SESSION['user_id'])) {
        $isi_komentar = $conn->real_escape_string($_POST['isi_komentar']);
        $id_user_komentar = (int)$_SESSION['user_id'];
        $id_game_komentar = (int)$_POST['id_game_komentar']; // Diambil dari hidden input

        $sql_insert = "INSERT INTO komentar (id_user, id_game, isi_komentar) VALUES ($id_user_komentar, $id_game_komentar, '$isi_komentar')";
        if ($conn->query($sql_insert)) {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>Komentar berhasil ditambahkan!</div>";
            // Refresh halaman untuk memuat komentar baru
            header("Location: " . BASE_URL . "game_detail.php?id=" . $id_game_komentar);
            exit();
        } else {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Gagal mengirim komentar: " . $conn->error . "</div>";
        }
    } else {
        $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Anda harus login untuk berkomentar.</div>";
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
    <div class="w-full h-48 sm:h-72 bg-gray-300 border-2 border-black flex items-center justify-center mb-5">
        <h2 class="text-lg sm:text-2xl font-bold border-none p-0">[ GAMBAR COVER / TRAILER ]</h2>
    </div>
    
    <h1 class="text-xl sm:text-3xl font-bold border-b-2 border-black pb-2 mb-1"><?php echo $game['judul']; ?></h1>
    <p class="font-bold text-gray-500 text-sm sm:text-base">Genre: <?php echo $game['genre']; ?> | Diunggah: <?php echo $game['tanggal_unggah']; ?></p>
    
    <div class="border-t-2 border-b-2 border-black py-5 my-5">
        <h3 class="font-bold text-lg">Deskripsi:</h3>
        <p><?php echo nl2br($game['deskripsi']); ?></p>
    </div>

    <a href="<?php echo BASE_URL; ?>download.php?id=<?php echo $game['id_game']; ?>" class="block bg-black text-white text-center no-underline font-bold w-full py-4 text-base sm:text-lg border-2 border-black transition-colors duration-200 hover:bg-white hover:text-black box-border">
        DOWNLOAD GAME (<?php echo round($game['ukuran_file'], 2); ?> MB)
    </a>
    
    <div class="mt-8 sm:mt-10">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b-2 border-black pb-2 gap-2">
            <h2 class="text-xl sm:text-2xl font-bold border-none p-0 m-0">Devlog & Update</h2>
            
            <?php 
            // Tampilkan tombol "Tulis Devlog" HANYA jika user yang login adalah pemilik game ini
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $game['id_user']) {
                echo "<a href='".BASE_URL."tambah_devlog.php?id_game=".$game['id_game']."' class='inline-block bg-white text-black no-underline px-4 py-2 text-sm border border-black hover:bg-black hover:text-white transition-colors'>+ Tulis Update Baru</a>";
            }
            ?>
        </div>

        <div class="mt-5">
            <?php
            // Mengambil data devlog dari database berdasarkan id_game
            $sql_devlog = "SELECT * FROM devlogarticle WHERE id_game = $id_game ORDER BY tanggal_publikasi DESC";
            $result_devlog = $conn->query($sql_devlog);

            if ($result_devlog && $result_devlog->num_rows > 0) {
                while($log = $result_devlog->fetch_assoc()) {
                    // Tampilan per kotak artikel devlog
                    echo "
                    <div class='bg-gray-50 border-2 border-gray-500 p-4 mb-5'>
                        <h3 class='mt-0 mb-1 font-bold text-base sm:text-lg border-none'>" . htmlspecialchars($log['judul_artikel']) . "</h3>
                        <p class='text-xs text-gray-500 mb-4'>Dipublikasikan pada: " . date('d F Y, H:i', strtotime($log['tanggal_publikasi'])) . "</p>
                        <div class='leading-relaxed'>
                            " . nl2br(htmlspecialchars($log['konten'])) . "
                        </div>
                    </div>";
                }
            } else {
                echo "<p class='text-gray-500 italic'>Kreator belum membagikan catatan devlog untuk game ini.</p>";
            }
            ?>
        </div>
    </div>

    <div class="mt-10 sm:mt-12 border-t-[3px] border-black pt-5">
        <h2 class="border-l-[5px] border-black pl-2 sm:pl-3 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Komentar & Diskusi</h2>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-gray-100 border-[3px] border-black shadow-brutal-lg mb-6 sm:mb-8">
                <form action="" method="POST" class="m-0">
                    <input type="hidden" name="id_game_komentar" value="<?php echo $game['id_game']; ?>">
                    <div class="mb-2">
                        <textarea name="isi_komentar" rows="3" required placeholder="Tinggalkan feedback, review, atau laporkan bug ke kreator..." class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono text-sm sm:text-base"></textarea>
                    </div>
                    <button type="submit" name="submit_komentar" class="bg-black text-white px-4 sm:px-5 py-2 sm:py-3 border-none text-sm font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Kirim Komentar</button>
                </form>
            </div>
        <?php else: ?>
            <div class="max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg mb-6 sm:mb-8 text-center">
                <p>Silakan <a href="<?php echo BASE_URL; ?>auth/login.php" class="text-black font-bold">Login</a> untuk ikut berdiskusi dan memberikan feedback.</p>
            </div>
        <?php endif; ?>

        <div class="space-y-2 sm:space-y-3">
            <?php
            // Query mengambil komentar beserta nama user dengan JOIN
            $sql_komentar = "SELECT k.*, u.username, u.role FROM komentar k JOIN user u ON k.id_user = u.id_user WHERE k.id_game = $id_game ORDER BY k.tanggal_post DESC";
            $res_komentar = $conn->query($sql_komentar);

            if($res_komentar && $res_komentar->num_rows > 0) {
                while($komen = $res_komentar->fetch_assoc()) {
                    // Beri label khusus jika yang berkomentar adalah Creator platform
                    $badge = ($komen['role'] == 'Creator') ? " <span class='bg-black text-white text-[10px] px-1 py-0.5'>CREATOR</span>" : "";
                    
                    // Beri label khusus jika yang berkomentar adalah pemilik game itu sendiri
                    if ($komen['id_user'] == $game['id_user']) {
                        $badge = " <span class='bg-gray-600 text-white text-[10px] px-1 py-0.5'>DEVELOPER</span>";
                    }

                    echo "<div class='border border-gray-300 bg-white p-3 sm:p-4'>";
                    echo "<div class='mb-1 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1'><div><strong class='text-sm sm:text-base'>" . htmlspecialchars($komen['username']) . "</strong>" . $badge . "</div><span class='text-xs text-gray-400'>" . date('d M Y, H:i', strtotime($komen['tanggal_post'])) . "</span></div>";
                    echo "<div class='text-gray-700 leading-relaxed text-sm sm:text-base'>" . nl2br(htmlspecialchars($komen['isi_komentar'])) . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p class='text-gray-500 italic text-center'>Belum ada diskusi. Jadilah pemain pertama yang memberikan ulasan!</p>";
            }
            ?>
        </div>
    </div>
    
<?php 
} else {
    echo "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Game tidak ditemukan atau belum dipublikasikan.</div>";
}
include BASE_PATH . 'includes/footer.php'; 
?>