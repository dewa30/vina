<?php
include "koneksi.php";

if(isset($_POST['upload'])){

    $id_mobil = $_POST['id_mobil'];
    $judul = '';

    // ambil judul mobil berdasarkan id
    $ambilMobil = mysqli_query($koneksi, 
        "SELECT judul FROM tb_mobil WHERE id_mobil='$id_mobil'");
    $dataMobil = mysqli_fetch_assoc($ambilMobil);
    $judul = $dataMobil['judul'];

    $jumlahFile = count($_FILES['file']['name']);

    for($i=0; $i<$jumlahFile; $i++){

        $namaFile = $_FILES['file']['name'][$i];
        $tmpFile  = $_FILES['file']['tmp_name'][$i];
        $size     = $_FILES['file']['size'][$i];

        if($namaFile != ""){

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            // tentukan tipe file
            if(in_array($ext, ['jpg','jpeg','png','webp'])){
    $tipe = "gambar";

} elseif($ext == 'pdf'){
    $tipe = "pdf";

} elseif(in_array($ext, ['doc','docx'])){
    $tipe = "word";

} elseif(in_array($ext, ['mp4','mov','avi'])){
    $tipe = "video";
	if($size > 41943040){ // 40MB
        echo "<script>alert('Ukuran video maksimal 40MB!');</script>";
        continue; // skip file ini
    }

    $namaBaru = time().'_'.$i.'.mp4';
    move_uploaded_file($tmpFile, "file/".$namaBaru);


} else {
    continue; // skip file tidak dikenal
}


           // tentukan tipe file
if(in_array($ext, ['jpg','jpeg','png','webp'])){
    $tipe = "gambar";

} elseif($ext == 'pdf'){
    $tipe = "pdf";

} elseif(in_array($ext, ['doc','docx'])){
    $tipe = "word";

} elseif(in_array($ext, ['mp4','mov','avi'])){
    $tipe = "video";
    if($size > 41943040){
        echo "<script>alert('Ukuran video maksimal 40MB!');</script>";
        continue;
    }

    $namaBaru = time().'_'.$i.'.mp4';
    move_uploaded_file($tmpFile, "file/".$namaBaru);

} else {
    continue;
}


            mysqli_query($koneksi,
                "INSERT INTO tb_media 
                (id_mobil, judul, nama_file, tipe_file, tanggal)
                VALUES 
                ('$id_mobil', '$judul', '$namaBaru', '$tipe', NOW())"
            );
        }
    }

    echo "<script>alert('Upload berhasil!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Media Produk</title>
<style>
body{
    font-family: Arial;
    background: #f1f2f6;
}

.upload-box{
    width: 550px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.upload-box h2{
    text-align: center;
    margin-bottom: 20px;
}

select, input[type=file]{
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button{
    width: 100%;
    padding: 12px;
    background: #e74c3c;
    border: none;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}

button:hover{
    background: #c0392b;
}
</style>
</head>
<body>

<div class="upload-box">
    <h2>Upload Media Produk</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Pilih Mobil</label>
        <select name="id_mobil" required>
<option value="">-- Pilih Mobil --</option>

<?php
$q = mysqli_query($koneksi, "SELECT * FROM tb_mobil ORDER BY judul ASC");

if(!$q){
    die("Query error: " . mysqli_error($koneksi));
}

if(mysqli_num_rows($q) > 0){
    while($m = mysqli_fetch_assoc($q)){
        echo "<option value='".$m['id_mobil']."'>".$m['judul']."</option>";
    }
}else{
    echo "<option value=''>Data mobil kosong</option>";
}
?>
</select>


        <label>Pilih File (Bisa Pilih Lebih dari 1)</label>
        <input type="file" name="file[]" multiple required>

        <button type="submit" name="upload">Upload Sekarang</button>

    </form>
</div>

</body>
</html>
