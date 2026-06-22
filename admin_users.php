<?php 
require_once 'config.php';

// Logika Pemrosesan Action Promosi Role
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    if ($action == 'promote') {
        $update_sql = "UPDATE user SET role = 'Creator' WHERE id_user = $id";
        if ($conn->query($update_sql) === TRUE) {
            $_SESSION['message'] = "<div class='alert success'>Berhasil: User ID $id telah dipromosikan menjadi Creator.</div>";
        } else {
            $_SESSION['message'] = "<div class='alert error'>Error memproses data.</div>";
        }
    }
    header("Location: admin_users.php");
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

<h1>Manajemen Pengguna</h1>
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
            <th>ID User</th>
            <th>Username</th>
            <th>Email</th>
            <th>Tanggal Daftar</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql_users = "SELECT * FROM user ORDER BY id_user DESC";
        $result_users = $conn->query($sql_users);

        if ($result_users && $result_users->num_rows > 0) {
            while($row = $result_users->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id_user']."</td>";
                echo "<td><strong>".$row['username']."</strong></td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['tanggal_daftar']."</td>";
                echo "<td>".$row['role']."</td>";
                echo "<td>";
                
                // Tampilkan tombol Jadikan Creator hanya untuk user dengan role Player
                if ($row['role'] == 'Player') {
                    echo "<a href='admin_users.php?action=promote&id=".$row['id_user']."' class='btn-detail' style='background-color:#fff; color:#000; padding: 5px 10px;'>Jadikan Creator</a>";
                } else {
                    echo "-";
                }
                
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data pengguna.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>