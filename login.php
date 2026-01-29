<?php
session_start();
// ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
$user_benar = "admin";
$pass_benar = "123";
// Validasi 
if (($username == "admin" && $password == "123")) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    herder("Location: dashboard.php");
    exit;
} else {
    echo "<script>
    alert('Username/Email atau password salah bos!!!');
    window.location='index.php';
    </script>";
}