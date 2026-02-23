<?php
include "koneksi.php";

$id = $_GET['id'] ?? 0;
$id = intval($id);

if($id <= 0){
    header("Location: berita.php");
    exit;
}

/* Tambah views */
mysqli_query($koneksi,
    "UPDATE tb_berita SET views = views + 1 WHERE id_berita='$id'");

/* Ambil data */
$query = mysqli_query($koneksi,
    "SELECT * FROM tb_berita WHERE id_berita='$id'");

$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<h2 style='text-align:center;margin-top:100px;'>Berita tidak ditemukan</h2>";
    exit;
}

/* Buat slug untuk share */
$slug = strtolower(str_replace(' ','-',$data['judul']));
$currentURL = "http://".$_SERVER['HTTP_HOST']."/suzuki_vina/berita/".$data['id_berita']."/".$slug;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($data['judul']); ?> - Suzuki Mobil Purworejo</title>
<base href="http://localhost/suzuki_vina/">
<link rel="stylesheet" href="style.css">
</head>

<body class="bg-berita">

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
        <li><a href="berita.php" class="active">Berita</a></li>
        <li><a href="kontak.php">Kontak</a></li>
    </ul>
</nav>

<header class="pro">
<div class="overlay-produk"></div>
<div class="pro-content">

<!-- JUDUL -->
<div class="page-titleproduk">
    <h1><?= htmlspecialchars($data['judul']); ?></h1>
</div>
<div class="produk-detail">
<!-- ================= KONTEN UTAMA ================= -->
<div style="width:70%; float:left;">

<div class="detail-card fade-in">

<p class="tanggal">
📅 <?= date("d M Y", strtotime($data['tanggal'])); ?>
 || ✍ <?= htmlspecialchars($data['penulis']); ?>
 || 👁 <?= $data['views']; ?> x dilihat
</p>

<?php if(!empty($data['nama_file'])){ ?>
<img 
src="berita/<?= htmlspecialchars($data['nama_file']); ?>"
onclick="openZoom(this.src)">
<?php } ?>

<div class="deskripsi-berita">
<?= nl2br(htmlspecialchars($data['deskripsi'])); ?>
</div>

<br>

<a target="_blank"
href="https://wa.me/?text=<?= urlencode('Baca berita ini: '.$currentURL); ?>"
class="btn-wa">
🔥 Share WhatsApp
</a>

<br><br>

<a href="berita.php" class="btn-file">
← Kembali ke Berita
</a>

<hr style="margin:50px 0;">

<h3 class="related-title">🔥 Berita Terkait</h3>

<div class="related-wrapper">

<?php
$related = mysqli_query($koneksi,
"SELECT * FROM tb_berita 
 WHERE id_berita != '$id'
 ORDER BY id_berita DESC
 LIMIT 3");

while($r = mysqli_fetch_assoc($related)){
$slugRel = strtolower(str_replace(' ','-',$r['judul']));
?>

<a href="berita/<?= $r['id_berita']; ?>/<?= $slugRel; ?>" class="related-card">

    <?php if(!empty($r['nama_file'])){ ?>
        <img src="berita/<?= htmlspecialchars($r['nama_file']); ?>" class="related-img">
    <?php } ?>

    <div class="related-content">
        <h4><?= htmlspecialchars($r['judul']); ?></h4>
        <span>👁 <?= $r['views']; ?>x dibaca</span>
    </div>

</a>

<?php } ?>

</div>

</div>
</div>


<!-- ================= SIDEBAR ================= -->
<div style="width:35%; float:right;" class="sidebar">

<h3>Kategori</h3>
<?php
$kategori = mysqli_query($koneksi,
"SELECT DISTINCT kategori FROM tb_berita WHERE kategori!=''");
while($k = mysqli_fetch_assoc($kategori)){
?>
<p>
<a href="berita.php?kategori=<?= $k['kategori']; ?>">
<?= $k['kategori']; ?>
</a>
</p>
<?php } ?>

<hr>

<h3>🔥 Berita Populer</h3>
<?php
$pop = mysqli_query($koneksi,
"SELECT * FROM tb_berita ORDER BY views DESC LIMIT 5");
while($p=mysqli_fetch_assoc($pop)){
$slugPop = strtolower(str_replace(' ','-',$p['judul']));
?>
<div class="populer-item">
    <a href="berita/<?= $p['id_berita']; ?>/<?= $slugPop; ?>">
        
        <?php if(!empty($p['nama_file'])){ ?>
            <img src="berita/<?= htmlspecialchars($p['nama_file']); ?>" class="populer-img">
        <?php } ?>

       <div class="populer-text">
    <span class="populer-judul">
        <?= htmlspecialchars($p['judul']); ?>
    </span>
    <span class="populer-view">
        👁 <?= $p['views']; ?>x dilihat
    </span>
</div>

    </a>
</div>
<?php } ?>

</div>

<div style="clear:both;"></div>

</div>
</header>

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
function openZoom(src){
    document.getElementById("zoomTarget").src = src;
    document.getElementById("imgZoom").style.display = "flex";
}
function closeZoom(){
    document.getElementById("imgZoom").style.display = "none";
}
</script>

</body>
</html>