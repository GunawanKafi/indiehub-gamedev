<?php 
require_once '../includes/config.php';

// Logika Pemrosesan Action Moderasi
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    if ($action == 'approve') {
        $update_sql = "UPDATE GameProject SET status = 'Published' WHERE id_game = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>SISTEM: Game ID $id berhasil di-publish!</div>";
        }
    } elseif ($action == 'reject') {
        $update_sql = "UPDATE GameProject SET status = 'Banned' WHERE id_game = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>SISTEM: Game ID $id ditolak (Banned).</div>";
        }
    }
    // Redirect kembali ke halaman moderasi, bukan admin.php
    header("Location: " . BASE_URL . "admin/admin_moderasi.php");
    exit();
}

// Validasi Akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Akses Ditolak: Anda bukan Administrator.</div>";
    header("Location: " . BASE_URL . "index.php");
    exit();
}

include BASE_PATH . 'includes/header.php'; 
?>

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Moderasi Game Pending</h1>
<a href="<?php echo BASE_URL; ?>admin/admin.php" class="inline-block mb-5 text-black">&larr; Kembali ke Dashboard</a>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<!-- Desktop table -->
<div class="hidden sm:block">
    <table class="w-full border-collapse mt-5">
        <thead>
            <tr>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">ID</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Judul Game</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Genre</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Status</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_pending = "SELECT * FROM GameProject WHERE status = 'Pending'";
            $result_pending = $conn->query($sql_pending);

            if ($result_pending && $result_pending->num_rows > 0) {
                while($row = $result_pending->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['id_game']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'><strong>".$row['judul']."</strong></td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['genre']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['status']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>
                            <a href='".BASE_URL."admin/admin_moderasi.php?action=approve&id=".$row['id_game']."' class='inline-block bg-white text-black no-underline px-3 py-1 text-sm border border-black hover:bg-black hover:text-white transition-colors mr-1'>Approve</a> 
                            <a href='".BASE_URL."admin/admin_moderasi.php?action=reject&id=".$row['id_game']."' class='inline-block bg-black text-white no-underline px-3 py-1 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Reject</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='border border-black p-3 text-center'>Tidak ada game yang menunggu moderasi.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Mobile card view -->
<div class="sm:hidden mt-5 space-y-3">
    <?php
    if ($result_pending) {
        $result_pending->data_seek(0);
        if ($result_pending->num_rows > 0) {
            while($row = $result_pending->fetch_assoc()) {
                echo "<div class='border-2 border-black p-3 bg-gray-50'>";
                echo "<div class='text-xs text-gray-500'>ID: ".$row['id_game']."</div>";
                echo "<div class='font-bold text-base mt-1'>".$row['judul']."</div>";
                echo "<div class='text-sm text-gray-600'>".$row['genre']." &bull; ".$row['status']."</div>";
                echo "<div class='mt-3 flex gap-2'>";
                echo "<a href='".BASE_URL."admin/admin_moderasi.php?action=approve&id=".$row['id_game']."' class='flex-1 text-center bg-white text-black no-underline px-2 py-2 text-sm border border-black hover:bg-black hover:text-white transition-colors'>Approve</a>";
                echo "<a href='".BASE_URL."admin/admin_moderasi.php?action=reject&id=".$row['id_game']."' class='flex-1 text-center bg-black text-white no-underline px-2 py-2 text-sm border border-black hover:bg-white hover:text-black transition-colors'>Reject</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-center text-gray-500'>Tidak ada game yang menunggu moderasi.</p>";
        }
    }
    ?>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>