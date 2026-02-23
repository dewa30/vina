<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$notif = "";

if(isset($_POST['upload'])){

    $file      = $_FILES['video'];
    $namaFile  = $file['name'];
    $tmp       = $file['tmp_name'];
    $size      = $file['size'];
    $error     = $file['error'];

    $maxSize = 20 * 1024 * 1024; // 20MB

    if($error === 0){

        // ambil ekstensi
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        // validasi format
        if($ext !== 'mp4'){
            $notif = "<div class='alert-error'>Format harus MP4 ❌</div>";
        }

        // validasi ukuran
        elseif($size > $maxSize){
            $notif = "<div class='alert-error'>Ukuran maksimal 20MB ❌</div>";
        }

        else {

            // rename otomatis
            $namaBaru = "video_" . time() . ".mp4";

            // nonaktifkan semua video lama
            mysqli_query($koneksi, "UPDATE tb_video SET keterangan=0");

            // upload file
            move_uploaded_file($tmp, "image/video/".$namaBaru);

            // simpan ke database
            mysqli_query($koneksi,
                "INSERT INTO tb_video (nama_video,keterangan)
                 VALUES ('$namaBaru',1)");

            $notif = "<div class='alert-success'>Video berhasil diupdate ✅</div>";
        }

    } else {
        $notif = "<div class='alert-error'>Terjadi kesalahan upload ❌</div>";
    }
}

$video = mysqli_query($koneksi,
    "SELECT * FROM tb_video WHERE keterangan=1 LIMIT 1");
$data = mysqli_fetch_assoc($video);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Video Background</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">

<div class="login-card" style="max-width:500px;">
    <h2>🎬 Edit Video Background</h2>

    <?php if(!empty($notif)) echo $notif; ?>

    <?php if(!empty($data['nama_video'])){ ?>
        <p>Video Aktif:</p>
        <video width="100%" controls>
            <source src="image/video/<?= $data['nama_video']; ?>" type="video/mp4">
        </video>
        <br><br>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="video" accept="video/mp4" required>
        <button type="submit" name="upload">Upload & Aktifkan</button>
    </form>

    <br>
    <a href="home-admin.php" class="back-link">← Kembali ke Dashboard</a>
</div>

</body>
</html>