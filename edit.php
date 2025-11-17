<?php 
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0d0d0d;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        h2 {
            color: #D4AF37;
            font-weight: 700;
        }

        .card {
            background: #111;
            border-radius: 18px;
            padding: 25px;
            border: 1px solid #D4AF37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.35);
        }

        label {
            font-weight: 600;
            color: #D4AF37;
        }

        .form-control, .form-select {
            background: #1a1a1a;
            border: 1px solid #444;
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.4);
        }

        .btn-gold {
            background: linear-gradient(90deg, #D4AF37, #b8962f);
            color: #000;
            font-weight: 700;
            border: none;
            transition: .3s;
        }
        .btn-gold:hover {
            transform: scale(1.07);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.8);
        }

        .btn-darkgold {
            background: #1a1a1a;
            border: 1px solid #D4AF37;
            color: #D4AF37;
            font-weight: 600;
        }
        .btn-darkgold:hover {
            background: #D4AF37;
            color: #000;
        }
    </style>
</head>

<body class="container py-4">

<h2 class="mb-4">✏ Edit Barang</h2>

<div class="card">

<form method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">    

    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama_barang'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
            <?php
            $q = mysqli_query($conn, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($q)) {
                $sel = $k['id'] == $data['kategori_id'] ? 'selected' : '';
                echo "<option $sel value='{$k['id']}'>{$k['nama_kategori']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah Stok</label>
        <input type="number" name="stok" min="0" class="form-control" value="<?= $data['jumlah_stok'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" min="0" class="form-control" value="<?= $data['harga'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
    </div>

    <button class="btn btn-gold" name="update">Update</button>
    <a href="index.php" class="btn btn-darkgold">Kembali</a>
</form>

</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE barang SET
        nama_barang='{$_POST['nama']}',
        kategori_id='{$_POST['kategori']}',
        jumlah_stok='{$_POST['stok']}',
        harga='{$_POST['harga']}',
        tanggal_masuk='{$_POST['tanggal']}'
        WHERE id='{$_POST['id']}'");

    echo "<script>
    alert('Data berhasil diperbarui!');
    location.href='index.php';
    </script>";
}
?>

</body>
</html>
