<?php 
require_once 'config.php';
include 'header.php'; 
?>

<h1>Jelajahi Game Indie</h1>

<?php
// Tampilkan pesan error jika ada pelanggaran hak akses
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<h2 class="section-title">Rekomendasi Hari Ini</h2>
<div class="game-grid">
    <?php
    $sql_rek = "SELECT * FROM GameProject WHERE status = 'Published' ORDER BY RAND() LIMIT 4";
    $result_rek = $conn->query($sql_rek);

    if ($result_rek && $result_rek->num_rows > 0) {
        while($row = $result_rek->fetch_assoc()) {
            echo "
            <div class='game-card'>
                <div class='cover-placeholder'>Cover: ".$row['judul']."</div>
                <h3>".$row['judul']."</h3>
                <p class='genre'>[ ".$row['genre']." ]</p>
                <a href='game_detail.php?id=".$row['id_game']."' class='btn-detail'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p>Belum ada game rekomendasi yang diterbitkan.</p>";
    }
    ?>
</div>

<h2 class="section-title">Genre: RPG</h2>
<div class="game-grid">
    <?php
    $sql_rpg = "SELECT * FROM GameProject WHERE status = 'Published' AND genre = 'RPG' LIMIT 4";
    $result_rpg = $conn->query($sql_rpg);

    if ($result_rpg && $result_rpg->num_rows > 0) {
        while($row = $result_rpg->fetch_assoc()) {
            echo "
            <div class='game-card'>
                <div class='cover-placeholder'>Cover: ".$row['judul']."</div>
                <h3>".$row['judul']."</h3>
                <a href='game_detail.php?id=".$row['id_game']."' class='btn-detail'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p>Belum ada game RPG yang diterbitkan.</p>";
    }
    ?>
</div>

<h2 class="section-title">Genre: Platformer</h2>
<div class="game-grid">
    <?php
    $sql_rpg = "SELECT * FROM GameProject WHERE status = 'Published' AND genre = 'Platformer' LIMIT 4";
    $result_rpg = $conn->query($sql_rpg);

    if ($result_rpg && $result_rpg->num_rows > 0) {
        while($row = $result_rpg->fetch_assoc()) {
            echo "
            <div class='game-card'>
                <div class='cover-placeholder'>Cover: ".$row['judul']."</div>
                <h3>".$row['judul']."</h3>
                <a href='game_detail.php?id=".$row['id_game']."' class='btn-detail'>Lihat Game</a>
            </div>";
        }
    } else {
        echo "<p>Belum ada game RPG yang diterbitkan.</p>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>