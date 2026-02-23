<?php
include "koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['simpan'])){

    $judul       = $_POST['judul'];
    $harga       = $_POST['harga'];
    $deskripsi   = $_POST['deskripsi'];
    $keterangan  = $_POST['keterangan'];
    $promo       = $_POST['promo'];
    $terlaris    = $_POST['terlaris'];

    $namaGambar  = $_FILES['gambar']['name'];
    $tmp         = $_FILES['gambar']['tmp_name'];
    $size        = $_FILES['gambar']['size'];

    if($namaGambar != ""){

        $ext = strtolower(pathinfo($namaGambar, PATHINFO_EXTENSION));

        if(in_array($ext, ['jpg','jpeg','png','webp'])){

            if($size <= 5000000){ // max 5MB

                $namaBaru = time().'_'.$namaGambar;

                move_uploaded_file($tmp, "image/slider/".$namaBaru);

                $query = "INSERT INTO tb_mobil
                (judul, gambar, harga, deskripsi, keterangan, promo, terlaris)
                VALUES
                ('$judul', '$namaBaru', '$harga', '$deskripsi', '$keterangan', '$promo', '$terlaris')";

                if(mysqli_query($koneksi, $query)){
                    echo "<script>alert('Data mobil berhasil disimpan!'); window.location='input_mobil.php';</script>";
                } else {
                    echo "Error Query: " . mysqli_error($koneksi);
                }

            } else {
                echo "<script>alert('Ukuran gambar terlalu besar! Max 5MB');</script>";
            }

        } else {
            echo "<script>alert('Format gambar harus JPG, PNG, atau WEBP');</script>";
        }

    } else {
        echo "<script>alert('Gambar wajib diupload');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Input Data Mobil</title>
<style>
body{
    font-family: Arial;
    background: #f4f6f9;
}

.form-box{
    width: 650px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

input, textarea, select{
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button{
    width: 100%;
    padding: 12px;
    background: #e74c3c;
    border: none;
    color: #fff;
    border-radius: 8px;
    cursor: pointer;
}

button:hover{
    background: #c0392b;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Input Data Mobil</h2>

<form method="POST" enctype="multipart/form-data">

<label>Judul Mobil</label>
<input type="text" name="judul" required>

<label>Harga</label>
<input type="text" name="harga" required>

<label>Deskripsi</label>
<textarea name="deskripsi" rows="4" required></textarea>

<label>Keterangan</label>
<select name="keterangan">
    <option value="1">Aktif</option>
    <option value="0">Nonaktif</option>
</select>

<label>Promo</label>
<select name="promo">
    <option value="0">Tidak</option>
    <option value="1">Ya</option>
</select>

<label>Terlaris</label>
<select name="terlaris">
    <option value="0">Tidak</option>
    <option value="1">Ya</option>
</select>

<label>Upload Gambar</label>
<input type="file" name="gambar" required>

<button type="submit" name="simpan">Simpan Data</button>

</form>
</div>

</body>
</html>
