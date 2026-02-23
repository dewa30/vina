<?php
include "koneksi.php";

$limit = 2;
$page  = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$where = "";
$url_kategori = "";

if(isset($_GET['kategori']) && $_GET['kategori'] != ""){
    $kat   = mysqli_real_escape_string($koneksi, $_GET['kategori']);
    $where = "WHERE kategori='$kat'";
    $url_kategori = "&kategori=".$kat;
}

/* Hitung total data */
$totalQ    = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_berita $where");
$totalData = mysqli_fetch_assoc($totalQ)['total'];
$totalPage = ceil($totalData / $limit);

/* Ambil data berita */
$query = mysqli_query($koneksi,
    "SELECT * FROM tb_berita 
     $where 
     ORDER BY id_berita DESC 
     LIMIT $start,$limit");

/* Ambil kategori unik */
$kategori = mysqli_query($koneksi,
    "SELECT DISTINCT kategori FROM tb_berita");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="shortcut icon" href="image/favicon.png">
<title>Berita - Suzuki Mobil Purworejo</title>
<link rel="stylesheet" href="style.css">

<style>
.fade-in{
    opacity:0;
    transform:translateY(20px);
    animation:fadeIn .6s ease forwards;
}
@keyframes fadeIn{
    to{opacity:1; transform:translateY(0);}
}
.pagination a{
    margin:5px;
    padding:8px 12px;
    background:#e60000;
    color:white;
    text-decoration:none;
}
.sidebar{
    margin-top:40px;
	color:white;
}
</style>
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
	<li><a href="berita.php">Berita</a></li>
    <li><a href="kontak.php">Kontak</a></li>
</ul>
</nav>

<header class="pro">
    <div class="overlay-produk"></div>
    <div class="pro-content">
        <div class="page-titleproduk">
            <h1>Berita Terbaru</h1>
        </div>

<div class="produk-detail">

<!-- KONTEN BERITA -->
<div class="konten-berita">

<?php
if(mysqli_num_rows($query) > 0){
while($row = mysqli_fetch_assoc($query)){
?>

<div class="detail-card fade-in">

<?php if(!empty($row['nama_file'])){ ?>
<img src="berita/<?= htmlspecialchars($row['nama_file']); ?>"
     onclick="openZoom(this.src)">
<?php } ?>

<h2>
<u><?= htmlspecialchars($row['judul']); ?></u>
</h2>

<p class="tanggal">
📅 <?= date("d M Y", strtotime($row['tanggal'])); ?>
| ✍ <?= htmlspecialchars($row['penulis']); ?>
| 👁 <?= $row['views']; ?>x
</p>

<p class="deskripsi">
<?= substr(strip_tags($row['deskripsi']),0,150); ?>...
</p>

<a href="berita/<?= $row['id_berita']; ?>/<?= strtolower(str_replace(' ','-',$row['judul'])); ?>"
   class="btn-file">
Baca Selengkapnya
</a>

</div>

<?php
}
}else{
echo "<p style='color:white;'>Belum ada berita.</p>";
}
?>

<!-- PAGINATION -->
<div class="pagination" style="text-align:center;margin-top:30px;">
<?php if($page>1){ ?>
<a href="?page=<?= $page-1 . $url_kategori; ?>">&laquo; Prev</a>
<?php } ?>
<?php for($i=1;$i<=$totalPage;$i++){ ?>
<a href="?page=<?= $i . $url_kategori; ?>" class="<?= ($i==$page)?'active':''; ?>"><?= $i; ?></a>
<?php } ?>
<?php if($page<$totalPage){ ?>
<a href="?page=<?= $page+1 . $url_kategori; ?>">Next &raquo;</a>
<?php } ?>
</div>

</div>

<!-- SIDEBAR -->
<div style="width:40%; float:right; margin-top:10px;" class="sidebar">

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

<h3 class="populer">🔥 Berita Populer</h3>
<?php
$pop = mysqli_query($koneksi,
"SELECT * FROM tb_berita ORDER BY views DESC LIMIT 10");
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
<div id="imgZoom" class="img-zoom" style="display:none;">
<span onclick="closeZoom()" style="position:absolute;top:20px;right:30px;font-size:35px;color:white;cursor:pointer;">&times;</span>
<img id="zoomTarget" style="max-width:90%;max-height:90%;">
</div>

<script>
function openZoom(src){
document.getElementById("zoomTarget").src=src;
document.getElementById("imgZoom").style.display="flex";
}
function closeZoom(){
document.getElementById("imgZoom").style.display="none";
}
</script>

</body>
</html>