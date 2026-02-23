<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
	<link rel="shortcut icon" href="image/favicon.png">
    <title>Suzuki Mobil Purworejo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-kredit">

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
			
			<h1>Syarat Kredit Mobil</h1>
        </div>
		<div class="kredit-container">

<!-- PERORANGAN -->
<div class="kredit-card">
<h2>🚗 Syarat Kredit Perorangan</h2>
<ul>
<li>Fotokopi KTP suami & istri</li>
<li>Fotokopi Kartu Keluarga</li>
<li>Fotokopi NPWP</li>
<li>Fotokopi Rekening Listrik / PBB</li>
<li>Slip gaji / surat keterangan usaha</li>
<li>Down Payment (DP) sesuai ketentuan</li>
</ul>
</div>

<!-- PERUSAHAAN -->
<div class="kredit-card">
<h2>🏢 Syarat Kredit Perusahaan</h2>
<ul>
<li>Fotokopi KTP Direksi</li>
<li>NPWP Perusahaan</li>
<li>SIUP / NIB</li>
<li>Akta pendirian & perubahan terakhir</li>
<li>Rekening koran 3 bulan terakhir</li>
<li>DP sesuai ketentuan leasing</li>
</ul>
</div>

</div>

<!-- CTA -->
<div class="kredit-cta">
<h3>Ingin Simulasi Kredit?</h3>
<a href="https://wa.me/621325381469" target="_blank" class="btn-kredit">
Ajukan Sekarang via WhatsApp
</a>
</div>

</div>


        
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