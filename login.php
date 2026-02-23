<?php
session_start();
include "koneksi.php";

$notif = "";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $cek = mysqli_query($koneksi, 
        "SELECT * FROM tb_admin 
         WHERE username='$username' 
         AND password='$password'");

    if(mysqli_num_rows($cek) > 0){
        $_SESSION['admin'] = $username;
        header("Location: home-admin.php");
        exit;
    } else {
        $notif = "<div class='alert-error'>Username atau Password salah ❌</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="bg-login">

<div class="login-container">
    <div class="login-card">
        <h2>🔒 Login Admin</h2>

        <?= $notif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <a href="index.php" class="back-link">← Kembali ke Website</a>
    </div>
</div>

</body>
</html>