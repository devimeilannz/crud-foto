<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM t_data WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $foto_baru = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if (empty($foto_baru)) {
        mysqli_query($koneksi, "UPDATE t_data SET nama='$nama' WHERE id='$id'");
    } else {
        if(file_exists("img/".$d['foto'])) { unlink("img/".$d['foto']); }
        move_uploaded_file($tmp, "img/".$foto_baru);
        mysqli_query($koneksi, "UPDATE t_data SET nama='$nama', foto='$foto_baru' WHERE id='$id'");
    }
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Unyu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Baloo 2', cursive;
            background-color: #fdf6e3;
        }
        
        .card { border: none; border-radius: 20px; }
        
        .card-header {
            background-color: #fab1a0; /* Pink pastel */
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 15px;
        }
        
        .img-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 20px;
            border: 5px solid #ff9f43;
        }
        
        .form-control { border-radius: 10px; border: 2px solid #f7d794; }
        
        .btn-custom-edit-save {
            background-color: #fab1a0;
            color: white;
            border-radius: 50px;
            font-weight: 600;
        }
        .btn-custom-edit-save:hover { background-color: #e17055; color: white; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h5 class="mb-0">Ubah Data Teman ✨</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-4 text-center">
                            <label class="d-block mb-2 text-muted fw-bold">Foto Saat Ini</label>
                            <img src="img/<?php echo $d['foto']; ?>" class="img-preview shadow-sm mb-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Teman</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mau Ganti Foto? (Opsional)</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" name="update" class="btn btn-custom-edit-save flex-grow-1">Simpan Perubahan!</button>
                            <a href="index.php" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>