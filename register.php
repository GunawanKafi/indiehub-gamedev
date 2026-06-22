<?php
// register.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);
    $tanggal_daftar = date('Y-m-d');
    
    // Enkripsi Password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek_email = $conn->query("SELECT id_user FROM User WHERE email = '$email'");
    if ($cek_email->num_rows > 0) {
        $message = "<div class='alert error'>Pendaftaran Gagal: Email sudah terdaftar.</div>";
    } else {
        $sql = "INSERT INTO User (username, email, password, tanggal_daftar, role) 
                VALUES ('$username', '$email', '$password', '$tanggal_daftar', '$role')";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "<div class='alert success'>Registrasi Berhasil! Silakan Login.</div>";
            header("Location: login.php");
            exit();
        } else {
            $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
        }
    }
}

include 'header.php'; 
?>

<div class="wireframe-container" style="max-width: 500px; margin-top: 40px;">
    <h2>Registrasi Akun</h2>
    <?php if(isset($message)) echo $message; ?>
    
    <form action="register.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 2px solid #666;">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 2px solid #666;">
        </div>
        <div class="form-group">
            <label>Daftar Sebagai (Role)</label>
            <select name="role">
                <option value="Player">Player (Hanya Download & Main)</option>
                <option value="Creator">Creator (Bisa Upload Game)</option>
            </select>
        </div>
        <button type="submit" name="register" style="width: 100%;">Daftar</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">Sudah punya akun? <a href="login.php" style="color:#000; font-weight:bold;">Login di sini</a></p>
</div>

<?php include 'footer.php'; ?>