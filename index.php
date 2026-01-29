<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Ini judul -->
    <title>Dani Mabim</title>
<!-- ini akhir judul -->
    <link rel="Icon" href="assets/Image/Logo Unsub.webp"/>
    <link rel="stylesheet" href="assets/CSS/style.css"/>
</head>

<body>
<div class="login-class">
        <h2 class="judul-login" style="color: #000000">LOGIN</h2>
        <form action="login.php" menthod="post" onsubmit="return validasi();">
            <label for="">USERNAME</label>
            <input type="text" name="username" id="username" placeholder="masukan nama anda" required>
            <label for="">PASSWORD</label>
            <input type="password" name="password" id="password" placeholder="masukan password anda" required>
            <input type="submit" value="LOGIN" class="login-button">
            <div class="eror" id="errorMsg"></div>
        </form>
</div>
<script src="assets/JS/script.js"></script>
</body>
</html>