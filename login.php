<?php
// login.php
require_once 'config.php';

// Jika sudah login, tidak boleh ke halaman login lagi
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password_input = $_POST['password'];

    $result = $conn->query("SELECT * FROM User WHERE email = '$email'");

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verifikasi kecocokan password
        if (password_verify($password_input, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            header("Location: index.php");
            exit();
        } else {
            $message = "<div class='alert error'>Password salah!</div>";
        }
    } else {
        $message = "<div class='alert error'>Email tidak ditemukan!</div>";
    }
}

include 'header.php'; 
?>

<div class="wireframe-container" style="max-width: 500px; margin-top: 40px;">
    <h2>Login Akun</h2>
    
    <?php 
    if(isset($_SESSION['message'])) {
        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
    if(isset($message)) echo $message; 
    ?>
    
    <form action="login.php" method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 2px solid #666;">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 2px solid #666;">
        </div>
        <button type="submit" name="login" style="width: 100%;">Login</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">Belum punya akun? <a href="register.php" style="color:#000; font-weight:bold;">Daftar di sini</a></p>
</div>

<?php include 'footer.php'; ?>