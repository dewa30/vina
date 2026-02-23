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
<?php
include "koneksi.php";

$video = mysqli_query($koneksi, 
    "SELECT nama_video FROM tb_video WHERE keterangan=1 LIMIT 1"
);
$dataVideo = mysqli_fetch_assoc($video);
?>
<!-- HERO -->
<header class="hero">
    <video autoplay muted loop playsinline>
        <source src="image/video/<?= $dataVideo['nama_video']; ?>" type="video/mp4">
    </video>

    <div class="overlay"></div>

    <div class="hero-content">
        <h1>Selamat Datang</h1>

        <!-- SLIDER -->
        <?php include "koneksi.php"; ?>

<div class="hero-slider">
    <div class="slides">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM tb_mobil WHERE keterangan=1 ORDER BY id_mobil ASC");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <?php
$pesan = urlencode("Halo, saya tertarik dengan mobil Suzuki ".$row['judul']);
?>

<a href="https://wa.me/6281325381469?text=<?= $pesan; ?>" target="_blank">
    <img src="image/slider/<?= $row['gambar']; ?>" alt="<?= $row['judul']; ?>">
</a>
        <?php } ?>
    </div>
</div>
<div class="bg-siku">
    <p class="title">Website Resmi Marketing Dealer Suzuki Mobil Purworejo</p>
    <p class="subtitle">DITHA AVINA – Suzuki Kedu Jogja Banyumas</p>
</div>
        <a href="produk.php" class="btn">Seputar Produk Kami</a>
    </div>

</header>
<!-- FOOTER -->
<footer class="footer">
    <p>
        © <?php echo date("Y"); ?> - Suzuki Mobil Purworejo. All Rights Reserved - Dibuat Oleh S.P.N.
    </p>
</footer>

</body>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelector('.slides');
    if (!slides) return;

    const total = slides.children.length;
    let index = 0;

    setInterval(() => {
        index++;
        if (index >= total) index = 0;
        slides.style.transform = `translateX(-${index * 100}%)`;
        slides.style.transition = '0.8s ease-in-out';
    }, 4000);
});
</script>



</html>
