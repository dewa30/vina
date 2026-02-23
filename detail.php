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
    <div class="det-content">
        <div class="page-titleproduk">
            <h1>Detail Produk</h1>
        </div>

        <div class="det-detail">
            <?php
$id = $_GET['id'];

// Ambil data mobil berdasarkan id
$queryMobil = mysqli_query($koneksi,
    "SELECT * FROM tb_mobil WHERE id_mobil='$id'"
);

$dataMobil = mysqli_fetch_assoc($queryMobil);

if(!$dataMobil){
    echo "Data tidak ditemukan.";
    exit;
}

$judulMobil = $dataMobil['judul'];

$pesan = urlencode(
    "Halo, saya tertarik dengan mobil Suzuki " . 
    $dataMobil['judul'] . 
    " dengan harga Rp" . 
    number_format($dataMobil['harga'], 0, ',', '.')
);
?>

<div class="ber-card">


    <img 
        src="image/slider/<?= $dataMobil['gambar']; ?>" 
        alt="<?= $dataMobil['judul']; ?>"
        onclick="openZoom(this.src)"
    >
	<h2><?= $dataMobil['judul']; ?></h2>
    <p class="harga">
        Rp <?= number_format($dataMobil['harga'], 0, ',', '.'); ?>
    </p>

    <p class="deskripsi">
        <?= $dataMobil['deskripsi']; ?>
    </p>
<br>
    <hr>
<h2>Galeri & Media</h2>

<div class="media-wrapper">

<?php
$queryMedia = mysqli_query($koneksi,
    "SELECT * FROM tb_media 
     WHERE judul='$judulMobil'"
);

if(mysqli_num_rows($queryMedia) > 0){

    while($media = mysqli_fetch_assoc($queryMedia)){

        $file = $media['nama_file'];
        $tipe = $media['tipe_file'];
?>

        <!-- GAMBAR -->
        <?php if($tipe == "gambar"){ ?>
            <div class="media-item">
                <img src="file/<?= $file; ?>" 
                     onclick="openZoom(this.src)">
            </div>
        <?php } ?>

        <!-- VIDEO -->
        <?php if($tipe == "video"){ ?>
            <div class="media-item">
                <video controls>
                    <source src="file/<?= $file; ?>" type="video/mp4">
                </video>
            </div>
        <?php } ?>
		<!-- PDF -->
        <?php if($tipe == "pdf"){ ?>
    <div class="media-item dokumen-card">
        <img src="image/pdf.png" alt="PDF">
        <p><?= $file; ?></p>
        <a href="file/<?= $file; ?>" target="_blank">
            Lihat PDF
        </a>
    </div>
<?php } ?>
		<!-- WORD -->
<?php if($tipe == "word"){ ?>
    <div class="media-item dokumen-card">
        <img src="image/word.png" alt="Word">
        <p><?= $file; ?></p>
        <a href="file/<?= $file; ?>" target="_blank">
            Download Word
        </a>
    </div>
<?php } ?>

<?php
    }

}else{
    echo "<p>Media belum tersedia.</p>";
}
?>

</div>


    <a href="https://wa.me/6281325381469?text=<?= $pesan; ?>" 
       target="_blank" 
       class="btn-wa">
       Konsultasi WhatsApp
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