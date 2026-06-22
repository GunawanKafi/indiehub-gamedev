<?php
// header.php
// Pastikan config.php sudah dipanggil sebelum header.php di file utama
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['role'] : '';
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndieHub - Prototipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              mono: ['"Courier New"', 'Courier', 'monospace'],
            },
            boxShadow: {
              'brutal': '5px 5px 0px #666',
              'brutal-lg': '10px 10px 0px #666',
              'brutal-hover': '8px 8px 0px #000',
            }
          }
        }
      }
    </script>
</head>
<body class="font-mono bg-gray-100 text-black m-0">
    <nav class="bg-black text-white px-4 sm:px-8 py-4 flex justify-between items-center relative">
        <div class="text-xl sm:text-2xl font-bold uppercase tracking-widest">IndieHub</div>
        
        <!-- Hamburger Button (Mobile) -->
        <button id="menuToggle" class="sm:hidden text-white text-2xl bg-transparent border border-dashed border-transparent hover:border-white px-2 py-1 cursor-pointer">
            &#9776;
        </button>

        <!-- Nav Links -->
        <ul id="navMenu" class="hidden sm:flex list-none m-0 p-0 flex-col sm:flex-row gap-2 sm:gap-5 absolute sm:relative top-full left-0 sm:top-auto sm:left-auto w-full sm:w-auto bg-black sm:bg-transparent z-50 px-4 sm:px-0 pb-4 sm:pb-0">
            <li><a href="<?php echo BASE_URL; ?>index.php" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">Home</a></li>
            
            <?php if($user_role == 'Creator' || $user_role == 'Admin'): ?>
                <li><a href="<?php echo BASE_URL; ?>upload.php" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">Upload Game</a></li>
            <?php endif; ?>

            <?php if($user_role == 'Admin'): ?>
                <li><a href="<?php echo BASE_URL; ?>admin/admin.php" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">Dashboard Admin</a></li>
            <?php endif; ?>

            <?php if($is_logged_in): ?>
                <?php 
                // Logika penentuan link profil secara dinamis berdasarkan role
                $profile_link = "#";
                if ($user_role == 'Creator' || $user_role == 'Admin') {
                    $profile_link = BASE_URL . "profil_studio.php";
                }
                ?>
                <li><a href="<?php echo $profile_link; ?>" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">[ <?php echo $username; ?> - <?php echo $user_role; ?> ]</a></li>
                <li><a href="<?php echo BASE_URL; ?>auth/logout.php" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">Logout</a></li>
            <?php else: ?>
                <li><a href="<?php echo BASE_URL; ?>auth/login.php" class="block text-white no-underline font-bold px-2 py-2 sm:py-1 border border-dashed border-transparent hover:border-white">Login / Daftar</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="max-w-4xl mx-auto my-5 p-4 sm:p-5 bg-white border-[3px] border-black shadow-brutal-lg">