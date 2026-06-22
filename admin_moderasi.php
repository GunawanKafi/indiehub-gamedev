<?php 
require_once 'config.php';

// Logika Pemrosesan Action Moderasi
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    if ($action == 'approve') {
        $update_sql = "UPDATE GameProject SET status = 'Published' WHERE id_game = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='alert success'>SISTEM: Game ID $id berhasil di-publish!</div>";
        }
    } elseif ($action == 'reject') {
        $update_sql = "UPDATE GameProject SET status = 'Banned' WHERE id_game = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='alert error'>SISTEM: Game ID $id ditolak (Banned).</div>";
        }
    }
    // Redirect kembali ke halaman moderasi, bukan admin.php
    header("Location: admin_moderasi.php");
    exit();
}

// Validasi Akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    $_SESSION['message'] = "<div class='alert error'>Akses Ditolak: Anda bukan Administrator.</div>";
    header("Location: index.php");
    exit();
}

include 'header.php'; 
?>

<h1>Moderasi Game Pending</h1>
<a href="admin.php" style="display: inline-block; margin-bottom: 20px; color: #000;">&larr; Kembali ke Dashboard</a>

<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<table class="wireframe-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul Game</th>
            <th>Genre</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql_pending = "SELECT * FROM GameProject WHERE status = 'Pending'";
        $result_pending = $conn->query($sql_pending);

        if ($result_pending && $result_pending->num_rows > 0) {
            while($row = $result_pending->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id_game']."</td>";
                echo "<td><strong>".$row['judul']."</strong></td>";
                echo "<td>".$row['genre']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>
                        <a href='admin_moderasi.php?action=approve&id=".$row['id_game']."' class='btn-detail' style='background-color:#fff; color:#000;'>Approve</a> 
                        <a href='admin_moderasi.php?action=reject&id=".$row['id_game']."' class='btn-detail'>Reject</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada game yang menunggu moderasi.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>