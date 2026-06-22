<?php
session_start();

// Dynamic BASE_URL and BASE_PATH detection
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'];
    
    // Get the physical root directory of the project
    $project_root = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $executing_script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
    
    // Calculate relative path of executing script to project root
    $relative_path = str_ireplace($project_root, '', $executing_script);
    $script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    
    // Strip relative path to get the base URL path
    $base_path_url = substr($script_name, 0, strlen($script_name) - strlen($relative_path));
    $base_path_url = rtrim($base_path_url, '/');
    
    define('BASE_URL', $protocol . $domainName . $base_path_url . '/');
    define('BASE_PATH', $project_root . '/');
}

$host = 'localhost';
$user = 'root';
$pass = ''; // Sesuaikan jika database MySQL Anda memiliki password
$db   = 'web_kafi';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>