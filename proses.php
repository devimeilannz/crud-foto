<?php
include 'koneksi.php';

if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    
    $path = "img/".$foto;

    if(move_uploaded_file($tmp, $path)){
        $query = "INSERT INTO t_data (nama, foto) VALUES ('$nama', '$foto')";
        mysqli_query($koneksi, $query);
        header("location:index.php");
    }
}
?>