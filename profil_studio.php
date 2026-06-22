<?php
require_once 'includes/config.php';
include BASE_PATH . 'includes/header.php';

// Ambil ID dari URL (untuk melihat profil orang lain) atau dari Session (untuk melihat profil sendiri)
$id_user_target = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

if ($id_user_target == 0) {
    echo "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Sistem: Profil tidak ditemukan atau Anda belum login.</div>";
    include BASE_PATH . 'includes/footer.php';
    exit();
}

$sql_studio = "SELECT * FROM studioprofile WHERE id_user = $id_user_target";
$result = $conn->query($sql_studio);

if ($result && $result->num_rows > 0) {
    $studio = $result->fetch_assoc();
    
    // Header Profil
    echo "<div class='max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg text-center'>";
    if ($studio['logo_url']) {
        echo "<div class='w-28 h-28 sm:w-36 sm:h-36 bg-gray-300 border border-black rounded-full mx-auto mb-5 flex items-center justify-center text-xs text-gray-600'>Logo: " . $studio['logo_url'] . "</div>";
    } else {
        echo "<div class='w-28 h-28 sm:w-36 sm:h-36 bg-gray-300 border border-black rounded-full mx-auto mb-5 flex items-center justify-center text-xs text-gray-600'>No Logo</div>";
    }
    
    echo "<h1 class='text-xl sm:text-3xl font-bold border-none p-0 m-0'>" . htmlspecialchars($studio['nama_studio']) . "</h1>";
    // Gunakan null coalescing operator (??) atau pengecekan variabel sebagai fallback
    $skor_kepercayaan = isset($studio['trust_score']) ? $studio['trust_score'] : 0;
    echo "<p class='text-gray-500 text-sm'>Trust Score: <strong>" . $skor_kepercayaan . "</strong></p>";
    echo "<div class='border-t border-dashed border-black my-5 pt-5 text-left'>";
    echo "<p>" . nl2br(htmlspecialchars($studio['deskripsi'])) . "</p>";
    echo "</div>";
    
    // Tombol Edit (Hanya muncul jika user sedang melihat profilnya sendiri)
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id_user_target) {
        echo "<a href='".BASE_URL."edit_profil.php' class='inline-block bg-white text-black no-underline px-4 py-2 text-sm border border-black hover:bg-black hover:text-white transition-colors'>Edit Profil Studio</a>";
    }
    echo "</div>";

    // Katalog Game Studio
    echo "<h2 class='border-l-[5px] border-black pl-2 sm:pl-3 mt-8 sm:mt-10 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold'>Katalog Game (".htmlspecialchars($studio['nama_studio']).")</h2>";
    echo "<div class='grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mt-5'>";
    
    // Tarik hanya game dengan status Published dari user ini
    $sql_games = "SELECT * FROM gameproject WHERE id_user = $id_user_target AND status = 'Published'";
    $result_games = $conn->query($sql_games);

    if ($result_games && $result_games->num_rows > 0) {
        while($row = $result_games->fetch_assoc()) {
            echo "
            <div class='bg-white border-2 border-black shadow-brutal p-4 text-center transition-transform duration-200 hover:-translate-y-1 hover:shadow-brutal-hover'>
                <div class='w-full h-28 sm:h-32 bg-gray-300 border border-black mb-2 flex items-center justify-center text-gray-600 text-xs'>Cover: ".$row['judul']."</div>
                <h3 class='my-2 text-base sm:text-lg font-bold'>".$row['judul']."</h3>
                <p class='m-0 mb-2 text-xs text-gray-500 uppercase'>[ ".$row['genre']." ]</p>
                <a href='".BASE_URL."game_detail.php?id=".$row['id_game']."' class='inline-block bg-black text-white no-underline px-3 sm:px-4 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p class='col-span-full text-gray-500'>Studio ini belum mempublikasikan game apapun ke publik.</p>";
    }
    echo "</div>";

} else {
    // Jika data tidak ditemukan di database
    echo "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Profil studio belum dibuat atau tidak ditemukan.</div>";
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id_user_target && ($_SESSION['role'] == 'Creator' || $_SESSION['role'] == 'Admin')) {
        echo "<a href='".BASE_URL."edit_profil.php' class='inline-block bg-black text-white no-underline px-4 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Buat Profil Studio Sekarang</a>";
    }
}

include BASE_PATH . 'includes/footer.php';
?>