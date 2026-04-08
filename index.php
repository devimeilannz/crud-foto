<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi CRUD Unyu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Baloo 2', cursive;
            background-color: #fdf6e3; /* Warna krem pastel lembut */
        }
        
        h2, h5 { font-weight: 800; color: #ff9f43; } /* Warna oranye pastel ceria */
        
        .card {
            border: none;
            border-radius: 20px; /* Sangat membulat */
            overflow: hidden;
        }
        
        .card-header {
            background-color: #f7d794; /* Kuning pastel */
            color: #ff9f43;
            border: none;
            padding: 15px 20px;
        }

        .btn-custom-add {
            background-color: #55efc4; /* Hijau mint pastel */
            color: #fff;
            border-radius: 50px;
            font-weight: 600;
        }
        .btn-custom-add:hover { background-color: #00b894; color: white; }

        .btn-custom-edit {
            background-color: #fab1a0; /* Pink pastel */
            color: white;
            border-radius: 50px;
            font-size: 14px;
        }
        .btn-custom-edit:hover { background-color: #e17055; color: white; }

        .btn-custom-delete {
            background-color: #ff7675; /* Merah pastel */
            color: white;
            border-radius: 50px;
            font-size: 14px;
        }
        .btn-custom-delete:hover { background-color: #d63031; color: white; }

        .img-unyu {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 15px;
            border: 3px solid #ff9f43;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #fab1a0;
        }
        .form-control:focus {
            box-shadow: 0 0 10px rgba(250, 177, 160, 0.5);
            border-color: #fab1a0;
        }
        
        table { border-collapse: separate; border-spacing: 0 10px; }
        table tbody tr {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        table tbody td, table tbody th { border: none; padding: 15px; }
        table tbody tr:hover { background-color: #fdf2e9; }
        
        .table-responsive { overflow-x: auto; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="display-4 mb-2">🎈cutiee galery 🧸</h2>
        <p class="text-muted fs-5">Selamat datang di tempat kelola data paling cutiee!</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h5 class="mb-0">✨ ayo berkenalan ✨</h5>
                </div>
                <div class="card-body p-4">
                    <form action="proses.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Siapa Namanya?</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Foto Paling Keren!</label>
                            <input type="file" name="foto" class="form-control" required>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-custom-add w-100">Simpan Data!</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-center">📋 Daftar Data Teman-Teman</h5>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 text-center">No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM t_data ORDER BY id DESC");
                                $no = 1;
                                while($d = mysqli_fetch_array($query)){
                                ?>
                                <tr class="rounded-pill">
                                    <td class="ps-3 text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                    <td>
                                        <img src="img/<?php echo $d['foto']; ?>" class="img-unyu shadow-sm">
                                    </td>
                                    <td class="fw-bold fs-5" style="color: #2d3436;"><?php echo $d['nama']; ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-custom-edit px-3">Ubah</a>
                                        <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-custom-delete px-3" onclick="return confirm('Huhu, yakin mau hapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>