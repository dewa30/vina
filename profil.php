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
    <div class="profil-overlay"></div>
    <div class="profil-section">
        <div class="page-titleproduk">
            <h1>Profil Dealer Kami</h1>
        </div>

       
    <div class="profil-container">

        <!-- Info Dealer -->
        <div class="profil-card">
            <img src="image/dealer.jpg" alt="Dealer Suzuki Purworejo" onclick="openZoom(this.src)">
            <h3>Suzuki Mobil Purworejo</h3>
            <p>Dealer resmi Suzuki di Purworejo</p>
			<p>melayani penjualan mobil baru, servis, dan konsultasi pembelian mobil.</p>
            <p><strong>Alamat:</strong> Jl. Brigjend Katamso No.175 Purworejo</p>
            
        </div>

        <!-- Profil Marketing -->
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM tb_profil ORDER BY id_profil ASC");
        while($row = mysqli_fetch_assoc($query)) {
				
            $wa = urlencode("Halo " . $row['nama'] . ", saya ingin bertanya tentang mobil Suzuki.");
        ?>
        <div class="profil-card">
            <img src="image/<?= $row['foto']; ?>" alt="<?= $row['nama']; ?>" onclick="openZoom(this.src)">
            <h3><?= $row['nama']; ?></h3>
            <p><strong><?= $row['jabatan']; ?></strong></p>
            <p><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
            <a href="https://wa.me/62<?= $row['no_wa']; ?>?text=<?= $wa; ?>" target="_blank" class="btn-wa">Konsultasi WhatsApp</a>
        </div>
        <?php } ?>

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