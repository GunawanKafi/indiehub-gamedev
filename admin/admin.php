<?php 
require_once '../includes/config.php';

// Validasi Akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Akses Ditolak: Anda bukan Administrator.</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

include BASE_PATH . 'includes/header.php'; 

// Mengambil Data Statistik
$q_games = $conn->query("SELECT COUNT(*) as total FROM gameproject WHERE status = 'Published'");
$total_games = $q_games ? $q_games->fetch_assoc()['total'] : 0;

$q_users = $conn->query("SELECT COUNT(*) as total FROM user");
$total_users = $q_users ? $q_users->fetch_assoc()['total'] : 0;

$q_top_games = $conn->query("SELECT judul, jumlah_download FROM gameproject WHERE status = 'Published' ORDER BY jumlah_download DESC LIMIT 3");
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Dashboard Administrator</h1>

<div class="max-w-4xl mx-auto my-0 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg">
    <div class="flex flex-col sm:flex-row gap-4 sm:gap-5 mb-8 sm:mb-10">
        <a href="<?php echo BASE_URL; ?>admin/admin_moderasi.php" class="flex-1 text-center bg-white text-black no-underline py-3 sm:py-4 text-sm sm:text-base border border-black font-bold hover:bg-black hover:text-white transition-colors">Moderasi Game Baru</a>
        <a href="<?php echo BASE_URL; ?>admin/admin_users.php" class="flex-1 text-center bg-white text-black no-underline py-3 sm:py-4 text-sm sm:text-base border border-black font-bold hover:bg-black hover:text-white transition-colors">Kelola Akun Pengguna</a>
    </div>

    <h2 class="border-l-[5px] border-black pl-2 sm:pl-3 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Statistik Platform</h2>
    <div class="flex flex-col sm:flex-row gap-4 sm:gap-5 mb-6 sm:mb-8 mt-4">
        <div class="flex-1 border-2 border-black p-4 sm:p-5 text-center bg-gray-50">
            <h3 class="font-bold text-sm sm:text-base">Total Game Rilis</h3>
            <p class="text-2xl sm:text-4xl font-bold m-0"><?php echo $total_games; ?></p>
        </div>
        <div class="flex-1 border-2 border-black p-4 sm:p-5 text-center bg-gray-50">
            <h3 class="font-bold text-sm sm:text-base">Total Pengguna</h3>
            <p class="text-2xl sm:text-4xl font-bold m-0"><?php echo $total_users; ?></p>
        </div>
    </div>

    <h2 class="border-l-[5px] border-black pl-2 sm:pl-3 bg-gray-200 inline-block pr-4 py-1 text-lg sm:text-xl font-bold">Top 3 Game (Berdasarkan Unduhan)</h2>
    
    <!-- Desktop table -->
    <div class="hidden sm:block">
        <table class="w-full border-collapse mt-5">
            <thead>
                <tr>
                    <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Peringkat</th>
                    <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Judul Game</th>
                    <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Total Unduhan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($q_top_games && $q_top_games->num_rows > 0) {
                    $rank = 1;
                    while($row = $q_top_games->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='border border-black p-2 sm:p-3 text-left'>#".$rank."</td>";
                        echo "<td class='border border-black p-2 sm:p-3 text-left'><strong>".$row['judul']."</strong></td>";
                        echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['jumlah_download']." kali</td>";
                        echo "</tr>";
                        $rank++;
                    }
                } else {
                    echo "<tr><td colspan='3' class='border border-black p-3 text-center'>Belum ada data unduhan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile card view -->
    <div class="sm:hidden mt-5 space-y-3">
        <?php
        if ($q_top_games) {
            $q_top_games->data_seek(0);
            $rank = 1;
            while($row = $q_top_games->fetch_assoc()) {
                echo "<div class='border-2 border-black p-3 bg-gray-50'>";
                echo "<div class='text-xs text-gray-500 uppercase mb-1'>#".$rank."</div>";
                echo "<div class='font-bold text-base'>".$row['judul']."</div>";
                echo "<div class='text-sm text-gray-600 mt-1'>".$row['jumlah_download']." unduhan</div>";
                echo "</div>";
                $rank++;
            }
        } else {
            echo "<p class='text-center text-gray-500'>Belum ada data unduhan.</p>";
        }
        ?>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>