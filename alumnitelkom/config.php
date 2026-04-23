<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "alumnitelkom";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Base URL
define('BASE_URL', 'http://localhost/alumnitelkom/');
?>