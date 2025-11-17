<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0a0a0a;
            color: #f5e8b8;
            font-family: "Poppins", sans-serif;
        }

        .card {
            border-radius: 18px;
            padding: 25px;
            background: repeating-linear-gradient(
                45deg,
                #0e0e0e,
                #0e0e0e 10px,
                #111 10px,
                #111 20px
            );
            border: 1px solid rgba(212, 175, 55, 0.6);
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.25);
        }

        h2 {
            color: #ffcf40;
            text-shadow: 0 0 10px rgba(255, 215, 100, 0.8);
            font-weight: 800;
            margin-bottom: 25px;
        }

        input, select {
            background: #111 !important;
            color: #f5e8b8 !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
            font-weight: 500;
        }

        input::placeholder {
            color: #c5b780 !important;
        }

        label {
            font-weight: 600;
            color: #ffcf40;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37, #b8860b);
            border: none;
            color: #000 !important;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 10px 16px;
            border-radius: 10px;
            text-transform: uppercase;
            box-shadow: 0 0 12px rgba(212, 175, 55, 0.45),
                        inset 0 0 12px rgba(255, 240, 150, 0.35);
            transition: 0.3s;
        }

        .btn-gold:hover {
            transform: translateY(-3px) scale(1.07);
            background: linear-gradient(135deg, #ffcf40, #d4af37);
            box-shadow: 0 0 18px rgba(255, 215, 100, 0.9),
                        inset 0 0 15px rgba(255, 245, 200, 0.7);
        }

        .btn-back {
            background: #333;
            border: 1px solid #555;
            color: #f5e8b8;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #555;
        }
    </style>

</head>

<body class="container py-4">

<div class="card mx-auto" style="max-width: 600px;">

    <h2>➕ Tambah Barang</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM kategori");
                while ($k = mysqli_fetch_assoc($q)) {
                    echo "<option value='{$k['id']}'>{$k['nama_kategori']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Stok</label>
            <input type="number" name="stok" min="0" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" min="0" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <button class="btn-gold" name="simpan">Simpan</button>
        <a href="index.php" class="btn-back btn ms-2">Kembali</a>
    </form>

</div>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO barang VALUES(
        '',
        '{$_POST['nama']}',
        '{$_POST['kategori']}',
        '{$_POST['stok']}',
        '{$_POST['harga']}',
        '{$_POST['tanggal']}'
    )");

    echo "
    <script>
    alert('Barang berhasil ditambah!');
    location.href='index.php';
    </script>";
}
?>

</body>
</html>
