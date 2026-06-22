<?php
// register.php
require_once '../includes/config.php';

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
        $message = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Pendaftaran Gagal: Email sudah terdaftar.</div>";
    } else {
        $sql = "INSERT INTO User (username, email, password, tanggal_daftar, role) 
                VALUES ('$username', '$email', '$password', '$tanggal_daftar', '$role')";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "<div class='p-4 border-2 border-black mb-5 font-bold bg-white border-dashed'>Registrasi Berhasil! Silakan Login.</div>";
            header("Location: " . BASE_URL . "auth/login.php");
            exit();
        } else {
            $message = "<div class='p-4 border-2 border-black mb-5 font-bold bg-gray-300'>Error: " . $conn->error . "</div>";
        }
    }
}

include BASE_PATH . 'includes/header.php'; 
?>

<div class="max-w-md mx-auto mt-8 sm:mt-10 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg">
    <h2 class="text-xl sm:text-2xl font-bold border-b-2 border-black pb-2">Registrasi Akun</h2>
    <?php if(isset($message)) echo $message; ?>
    
    <form action="<?php echo BASE_URL; ?>auth/register.php" method="POST">
        <div class="mb-5">
            <label class="block font-bold mb-1">Username</label>
            <input type="text" name="username" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <div class="mb-5">
            <label class="block font-bold mb-1">Email</label>
            <input type="email" name="email" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <div class="mb-5">
            <label class="block font-bold mb-1">Password</label>
            <input type="password" name="password" required class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
        </div>
        <div class="mb-5">
            <label class="block font-bold mb-1">Daftar Sebagai (Role)</label>
            <select name="role" class="w-full p-2 sm:p-3 border-2 border-gray-500 bg-gray-50 box-border font-mono">
                <option value="Player">Player (Hanya Download & Main)</option>
                <option value="Creator">Creator (Bisa Upload Game)</option>
            </select>
        </div>
        <button type="submit" name="register" class="w-full bg-black text-white py-3 border-none text-base font-bold uppercase cursor-pointer hover:bg-gray-700 transition-colors">Daftar</button>
    </form>
    <p class="text-center mt-4">Sudah punya akun? <a href="<?php echo BASE_URL; ?>auth/login.php" class="text-black font-bold">Login di sini</a></p>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>