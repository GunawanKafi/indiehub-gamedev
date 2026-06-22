<?php 
require_once 'includes/config.php';
include BASE_PATH . 'includes/header.php'; 
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Jelajahi Game Indie</h1>

<?php
// Tampilkan pesan error jika ada pelanggaran hak akses
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<h2 class="border-l-[5px] border-black pl-2 sm:pl-3 mt-8 sm:mt-10 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Rekomendasi Hari Ini</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mt-5">
    <?php
    $sql_rek = "SELECT * FROM GameProject WHERE status = 'Published' ORDER BY RAND() LIMIT 4";
    $result_rek = $conn->query($sql_rek);

    if ($result_rek && $result_rek->num_rows > 0) {
        while($row = $result_rek->fetch_assoc()) {
            echo "
            <div class='bg-white border-2 border-black shadow-brutal p-4 text-center transition-transform duration-200 hover:-translate-y-1 hover:shadow-brutal-hover'>
                <div class='w-full h-28 sm:h-32 bg-gray-300 border border-black mb-2 flex items-center justify-center text-gray-600 text-xs'>Cover: ".$row['judul']."</div>
                <h3 class='my-2 text-base sm:text-lg font-bold'>".$row['judul']."</h3>
                <p class='m-0 mb-2 text-xs text-gray-500 uppercase'>[ ".$row['genre']." ]</p>
                <a href='".BASE_URL."game_detail.php?id=".$row['id_game']."' class='inline-block bg-black text-white no-underline px-3 sm:px-4 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p class='col-span-full text-gray-500'>Belum ada game rekomendasi yang diterbitkan.</p>";
    }
    ?>
</div>

<h2 class="border-l-[5px] border-black pl-2 sm:pl-3 mt-8 sm:mt-10 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Genre: RPG</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mt-5">
    <?php
    $sql_rpg = "SELECT * FROM GameProject WHERE status = 'Published' AND genre = 'RPG' LIMIT 4";
    $result_rpg = $conn->query($sql_rpg);

    if ($result_rpg && $result_rpg->num_rows > 0) {
        while($row = $result_rpg->fetch_assoc()) {
            echo "
            <div class='bg-white border-2 border-black shadow-brutal p-4 text-center transition-transform duration-200 hover:-translate-y-1 hover:shadow-brutal-hover'>
                <div class='w-full h-28 sm:h-32 bg-gray-300 border border-black mb-2 flex items-center justify-center text-gray-600 text-xs'>Cover: ".$row['judul']."</div>
                <h3 class='my-2 text-base sm:text-lg font-bold'>".$row['judul']."</h3>
                <a href='".BASE_URL."game_detail.php?id=".$row['id_game']."' class='inline-block bg-black text-white no-underline px-3 sm:px-4 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p class='col-span-full text-gray-500'>Belum ada game RPG yang diterbitkan.</p>";
    }
    ?>
</div>

<h2 class="border-l-[5px] border-black pl-2 sm:pl-3 mt-8 sm:mt-10 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Genre: Platformer</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mt-5">
    <?php
    $sql_rpg = "SELECT * FROM GameProject WHERE status = 'Published' AND genre = 'Platformer' LIMIT 4";
    $result_rpg = $conn->query($sql_rpg);

    if ($result_rpg && $result_rpg->num_rows > 0) {
        while($row = $result_rpg->fetch_assoc()) {
            echo "
            <div class='bg-white border-2 border-black shadow-brutal p-4 text-center transition-transform duration-200 hover:-translate-y-1 hover:shadow-brutal-hover'>
                <div class='w-full h-28 sm:h-32 bg-gray-300 border border-black mb-2 flex items-center justify-center text-gray-600 text-xs'>Cover: ".$row['judul']."</div>
                <h3 class='my-2 text-base sm:text-lg font-bold'>".$row['judul']."</h3>
                <a href='".BASE_URL."game_detail.php?id=".$row['id_game']."' class='inline-block bg-black text-white no-underline px-3 sm:px-4 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p class='col-span-full text-gray-500'>Belum ada game Platformer yang diterbitkan.</p>";
    }
    ?>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>