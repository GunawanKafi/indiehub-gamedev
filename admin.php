<?php 
require_once 'config.php';

// Validasi Akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='alert error'>Akses Ditolak: Anda bukan Administrator.</div>";
    header("Location: index.php");
    exit();
}

include 'header.php'; 

// Mengambil Data Statistik
$q_games = $conn->query("SELECT COUNT(*) as total FROM gameproject WHERE status = 'Published'");
$total_games = $q_games ? $q_games->fetch_assoc()['total'] : 0;

$q_users = $conn->query("SELECT COUNT(*) as total FROM user");
$total_users = $q_users ? $q_users->fetch_assoc()['total'] : 0;

$q_top_games = $conn->query("SELECT judul, jumlah_download FROM gameproject WHERE status = 'Published' ORDER BY jumlah_download DESC LIMIT 3");
?>

<h1>Dashboard Administrator</h1>

<div class="wireframe-container">
    <div style="display: flex; gap: 20px; margin-bottom: 40px;">
        <a href="admin_moderasi.php" class="btn-detail" style="flex: 1; text-align: center; background-color: #fff; color: #000; padding: 15px; font-size: 16px;">Moderasi Game Baru</a>
        <a href="admin_users.php" class="btn-detail" style="flex: 1; text-align: center; background-color: #fff; color: #000; padding: 15px; font-size: 16px;">Kelola Akun Pengguna</a>
    </div>

    <h2 class="section-title">Statistik Platform</h2>
    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div style="flex: 1; border: 2px solid #000; padding: 20px; text-align: center; background-color: #f9f9f9;">
            <h3>Total Game Rilis</h3>
            <p style="font-size: 32px; font-weight: bold; margin: 0;"><?php echo $total_games; ?></p>
        </div>
        <div style="flex: 1; border: 2px solid #000; padding: 20px; text-align: center; background-color: #f9f9f9;">
            <h3>Total Pengguna</h3>
            <p style="font-size: 32px; font-weight: bold; margin: 0;"><?php echo $total_users; ?></p>
        </div>
    </div>

    <h2 class="section-title">Top 3 Game (Berdasarkan Unduhan)</h2>
    <table class="wireframe-table">
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Judul Game</th>
                <th>Total Unduhan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($q_top_games && $q_top_games->num_rows > 0) {
                $rank = 1;
                while($row = $q_top_games->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>#".$rank."</td>";
                    echo "<td><strong>".$row['judul']."</strong></td>";
                    echo "<td>".$row['jumlah_download']." kali</td>";
                    echo "</tr>";
                    $rank++;
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>Belum ada data unduhan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>