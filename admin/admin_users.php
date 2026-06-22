<?php 
require_once '../includes/config.php';

// Logika Pemrosesan Action Promosi Role
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    if ($action == 'promote') {
        $update_sql = "UPDATE user SET role = 'Creator' WHERE id_user = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>Berhasil: User ID $id telah dipromosikan menjadi Creator.</div>";
        } else {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Error memproses data.</div>";
        }
    }
    header("Location: " . BASE_URL . "admin/admin_users.php");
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

<h1 class="text-2xl sm:text-3xl font-bold border-b-2 border-black pb-2">Manajemen Pengguna</h1>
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
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">ID User</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Username</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Email</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Tanggal Daftar</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Role</th>
                <th class="border border-black p-2 sm:p-3 text-left bg-gray-300 font-bold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_users = "SELECT * FROM user ORDER BY id_user DESC";
            $result_users = $conn->query($sql_users);

            if ($result_users && $result_users->num_rows > 0) {
                while($row = $result_users->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['id_user']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'><strong>".$row['username']."</strong></td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['email']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['tanggal_daftar']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>".$row['role']."</td>";
                    echo "<td class='border border-black p-2 sm:p-3 text-left'>";
                    
                    // Tampilkan tombol Jadikan Creator hanya untuk user dengan role Player
                    if ($row['role'] == 'Player') {
                        echo "<a href='".BASE_URL."admin/admin_users.php?action=promote&id=".$row['id_user']."' class='inline-block bg-white text-black no-underline px-3 py-1 text-sm border border-black hover:bg-black hover:text-white transition-colors'>Jadikan Creator</a>";
                    } else {
                        echo "-";
                    }
                    
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='border border-black p-3 text-center'>Belum ada data pengguna.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Mobile card view -->
<div class="sm:hidden mt-5 space-y-3">
    <?php
    if ($result_users) {
        $result_users->data_seek(0);
        if ($result_users->num_rows > 0) {
            while($row = $result_users->fetch_assoc()) {
                echo "<div class='border-2 border-black p-3 bg-gray-50'>";
                echo "<div class='flex justify-between items-start'>";
                echo "<div><div class='font-bold text-base'>".$row['username']."</div>";
                echo "<div class='text-xs text-gray-500'>".$row['email']."</div></div>";
                echo "<span class='bg-black text-white text-[10px] px-2 py-0.5 uppercase'>".$row['role']."</span>";
                echo "</div>";
                echo "<div class='text-sm text-gray-600 mt-2'>Daftar: ".$row['tanggal_daftar']."</div>";
                if ($row['role'] == 'Player') {
                    echo "<a href='".BASE_URL."admin/admin_users.php?action=promote&id=".$row['id_user']."' class='block text-center mt-3 bg-white text-black no-underline px-3 py-2 text-sm border border-black hover:bg-black hover:text-white transition-colors'>Jadikan Creator</a>";
                }
                echo "</div>";
            }
        } else {
            echo "<p class='text-center text-gray-500'>Belum ada data pengguna.</p>";
        }
    }
    ?>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>