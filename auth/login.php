<?php
// login.php
require_once '../includes/config.php';

// Jika sudah login, tidak boleh ke halaman login lagi
if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "index.php");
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
            
            header("Location: " . BASE_URL . "index.php");
            exit();
        } else {
            $message = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Password salah!</div>";
        }
    } else {
        $message = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Email tidak ditemukan!</div>";
    }
}

include BASE_PATH . 'includes/header.php'; 
?>

<div class="max-w-md mx-auto mt-8 sm:mt-10 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg">
    <h2 class="text-xl sm:text-2xl font-bold border-b-2 border-black pb-2">Login Akun</h2>
    
    <?php 
    if(isset($_SESSION['message'])) {
        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
    if(isset($message)) echo $message; 
    ?>
    
    <form action="<?php echo BASE_URL; ?>auth/login.php" method="POST">
        <div class="mb-5">
            <label class="block font-bold mb-1">Email</label>
            <input type="email" name="email" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <div class="mb-5">
            <label class="block font-bold mb-1">Password</label>
            <input type="password" name="password" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <button type="submit" name="login" class="w-full bg-black text-white py-3 border-none text-base font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Login</button>
    </form>
    <p class="text-center mt-4">Belum punya akun? <a href="<?php echo BASE_URL; ?>auth/register.php" class="text-black font-bold">Daftar di sini</a></p>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>