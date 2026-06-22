<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = ''; // Sesuaikan jika database MySQL Anda memiliki password
$db   = 'indie_game_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>