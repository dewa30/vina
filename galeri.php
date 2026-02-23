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
<body>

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
			<h1>Dokumentasi Testimoni Pelanggan</h1>
        </div>

        <div class="produk-container">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tb_galeri WHERE keterangan=1 ORDER BY id_pelanggan DESC");

            while ($row = mysqli_fetch_assoc($query)) {
				
                
            ?>
            <div class="produk-card">
				
				<img 
                    src="image/galeri/<?= $row['gambar']; ?>" 
                    alt="<?= $row['judul']; ?>"
                    onclick="openZoom(this.src)"
                >
								
                <h3><u><?= $row['judul']; ?></u></h3>
				<h3><i><?= $row['nama_pelanggan']; ?></i></h3>
				<p class="tanggal">
                📅 <?= date("d M Y", strtotime($row['tgl_tayang'])); ?>
            </p>
                <p class="deskripsi"><?= $row['deskripsi']; ?></p>
				
	
            </div>
            <?php } ?>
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