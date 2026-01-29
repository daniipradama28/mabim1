<?php
session_start();
if (!isset($_SESSION['login'])) {
    header ("location: index.php");
    exit;
}
echo "Selamat berhasil login<br>";
echo $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DaniMabim</title>
</head>
<body>
    <a href="logout.php">Logout</a>
</body>
</html>
