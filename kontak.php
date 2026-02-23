<?php
include "koneksi.php";

$notif = "";

if(isset($_POST['kirim'])){

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nomor_wa = mysqli_real_escape_string($koneksi, $_POST['nomor_wa']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan    = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    $simpan = mysqli_query($koneksi,
        "INSERT INTO tb_pesan (nama,nomor_wa,email,pesan) 
         VALUES ('$nama','$nomor_wa','$email','$pesan')");

    if($simpan){
        $notif = "<div class='alert-success'>Pesan berhasil dikirim ✅</div>";
    } else {
        $notif = "<div class='alert-error'>Pesan gagal dikirim ❌</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
	<link rel="shortcut icon" href="image/favicon.png">
    <title>Suzuki Mobil Purworejo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-kontak">

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">
        <img src="image/logo.png" alt="Suzuki Mobil Purworejo">
    </div>
    <ul class="menu">
    <li><a href="index.php">Home</a></li>
    <li><a href="profil.php">Profil</a></li>
    <li class="dropdown">
        <a href="#">Layanan ▾</a>
        <ul class="submenu">
			<li><a href="produk.php">Galeri Produk</a></li>
            <li><a href="galeri.php">Testimoni</a></li>
            <li><a href="kredit.php">Syarat Kredit</a></li>
        </ul>
    </li>
	<li><a href="berita.php">Berita</a></li>
    <li><a href="kontak.php">Kontak</a></li>
</ul>
</nav>
 

<header class="pro">
    <div class="overlay-produk"></div>
    <div class="pro-content">
        <div class="page-titleproduk">
			
			<h1>Hubungi Kami</h1>
        </div>
		<div class="kontak-container">

            <!-- Informasi Kontak -->
            <div class="kontak-info">
                <h3>Informasi Dealer - Marketing</h3>
				<h3>Ditha Avina</h3>
				<h3>(Suzuki Kedu-Jogja-Banyumas)</h3>
				<p>------------------------------</p>
                <p>📍 Jl. Brigjend Katamso No.175 Purworejo</p>
                <p>📞 081325381469</p>
                <p>🕒 Senin - Minggu (24 Jam)</p>

                <a href="https://wa.me/6281325381469" target="_blank" class="btn-wa">
                    Chat via WhatsApp
                </a>
            </div>
			
			<!-- Form Kontak -->
            <div class="kontak-form">
    <h3>Kirim Pesan</h3>

    <?= $notif; ?>

    <form method="post">
        <input type="text" name="nama" placeholder="Nama Anda" required>

        <input type="text" name="nomor_wa" 
               placeholder="Nomor WhatsApp (08xxxxxxxxxx)" 
               required>

        <input type="email" name="email" placeholder="Email Anda" required>

        <textarea name="pesan" placeholder="Tulis pesan Anda..." required></textarea>

        <button type="submit" name="kirim">Kirim Pesan</button>
    </form>
</div>
			<div class="kontak-info">
			<div class="social-media">
    <h3>Follow Kami</h3>

    <div class="social-wrapper">

        <a href="https://www.instagram.com/vina_suzukisumberbarumobil?igsh=MXRzYzdqdjl6amNtZw==" target="_blank" class="social-card instagram">
            <span>📸 Instagram</span>
            <small>@vina_suzukisumberbarumobil</small>
        </a>

        <a href="https://www.tiktok.com/@vina_sumberbarumobil?_r=1&_t=ZS-944v2tnKSnt" target="_blank" class="social-card tiktok">
            <span>🎵 TikTok</span>
            <small>@vina_sumberbarumobil</small>
        </a>

        <a href="https://www.facebook.com/share/1DWuFRJBVE/" target="_blank" class="social-card facebook">
            <span>👍 Facebook</span>
            <small>Vina Suzuki Sumberbarumobil</small>
        </a>

    </div>
</div>
</div>

        </div>


        
    </div>
	<div class="admin-login-box">
    <a href="login.php" class="btn-admin">🔒 Login Admin</a>
</div>
</header>


<!-- FOOTER -->
<footer class="footer">
    <p>
        © <?php echo date("Y"); ?> - Suzuki Mobil Purworejo. All Rights Reserved - Dibuat Oleh S.P.N.
    </p>
</footer>
<!-- ZOOM IMAGE -->
<div id="imgZoom" class="img-zoom">
    <span class="close" onclick="closeZoom()">&times;</span>
    <img id="zoomTarget">
</div>

<script>
function openZoom(src) {
    document.getElementById("zoomTarget").src = src;
    document.getElementById("imgZoom").style.display = "flex";
}

function closeZoom() {
    document.getElementById("imgZoom").style.display = "none";
}
</script>


</body>



</html>





</html>