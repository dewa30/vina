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
            <h1>Produk Dealer Kami</h1>
        </div>

        <div class="produk-container">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tb_mobil WHERE keterangan=1 ORDER BY id_mobil DESC");

            while ($row = mysqli_fetch_assoc($query)) {
                $pesan = urlencode(
                    "Halo, saya tertarik dengan mobil Suzuki " . 
                    $row['judul'] . 
                    " dengan harga Rp" . 
                    number_format($row['harga'], 0, ',', '.')
                );
            ?>
            <div class="produk-card">
				
				<?php if ($row['promo'] == 1) { ?>
        <span class="badge-card promo">PROMO</span>
    <?php } ?>

    <?php if ($row['terlaris'] == 1) { ?>
        <span class="badge-card terlaris">TERLARIS</span>
    <?php } ?>
				<img 
                    src="image/slider/<?= $row['gambar']; ?>" 
                    alt="<?= $row['judul']; ?>"
                    onclick="openZoom(this.src)"
                >
								
                <h3><?= $row['judul']; ?></h3>
                <p class="harga">
                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                </p>
                <p class="deskripsi"><?= $row['deskripsi']; ?></p>
				<a href="detail.php?id=<?= $row['id_mobil']; ?>" 
					class="btn-detail">
					Detail Brosur
					</a>


                <a href="https://wa.me/6281325381469?text=<?= $pesan; ?>" 
                   target="_blank" 
                   class="btn-wa">
                   Konsultasi WhatsApp
                </a>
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