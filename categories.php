<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0d0d0d;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        h2, h5 {
            color: #D4AF37;
            font-weight: 700;
        }

        /* --- CARD STYLE BLACK-GOLD --- */
        .card {
            border-radius: 18px;
            background: #111;
            border: 1px solid #D4AF37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
        }

        /* TABLE GOLD STYLE */
        table {
            color: #fff;
        }
        thead {
            background: linear-gradient(90deg, #D4AF37, #b8962f);
            color: #000;
            font-weight: 700;
        }
        tbody tr {
            background: #1a1a1a;
            border-bottom: 1px solid #333;
        }
        tbody tr:hover {
            background: #2a2a2a;
            box-shadow: inset 0 0 10px rgba(212, 175, 55, 0.3);
        }

        /* BUTTON GOLD GLOSSY */
        .btn-gold {
            background: linear-gradient(90deg, #D4AF37, #b8962f);
            color: #000;
            font-weight: 700;
            border: none;
            transition: 0.3s;
        }
        .btn-gold:hover {
            transform: scale(1.07);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.7);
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

        .btn-danger {
            font-weight: 700;
        }

        /* Modal */
        .modal-content {
            background: #111;
            border: 2px solid #D4AF37;
            color: #fff;
            border-radius: 15px;
        }
        .modal-header {
            border-bottom: 1px solid #D4AF37;
        }
        .form-control {
            background: #1b1b1b;
            border: 1px solid #444;
            color: #fff;
        }
        .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.5);
        }
    </style>
</head>
<body class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">📁 Kelola Kategori</h2>
    <a href="index.php" class="btn btn-darkgold">⬅ Kembali</a>
</div>

<?php
// --- CREATE ---
if (isset($_POST['add'])) {
    $kategori = $_POST['nama_kategori'];
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori')");
    echo "<script>alert('Kategori berhasil ditambahkan!'); window.location='categories.php';</script>";
}

// --- UPDATE ---
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $kategori = $_POST['nama_kategori'];
    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$kategori' WHERE id=$id");
    echo "<script>alert('Kategori berhasil diperbarui!'); window.location='categories.php';</script>";
}

// --- DELETE ---
if (isset($_GET['delete'])) {
    $idDelete = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id=$idDelete");
    echo "<script>alert('Kategori berhasil dihapus!'); window.location='categories.php';</script>";
}
?>

<!-- FORM TAMBAH -->
<div class="card shadow mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">➕ Tambah Kategori Baru</h5>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori..." required>
            </div>
            <div class="col-md-3">
                <button name="add" class="btn btn-gold w-100">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- TABLE -->
<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($q)) : ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nama_kategori'] ?></td>
                    <td>
                        <!-- Edit -->
                        <button class="btn btn-darkgold btn-sm" data-bs-toggle="modal"
                                data-bs-target="#editModal<?= $row['id'] ?>">✏ Edit</button>

                        <!-- Delete -->
                        <a href="categories.php?delete=<?= $row['id'] ?>"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                           class="btn btn-danger btn-sm">🗑 Hapus</a>
                    </td>
                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Kategori</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="text" name="nama_kategori" class="form-control"
                                           value="<?= $row['nama_kategori'] ?>" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="edit" class="btn btn-gold">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
            </tbody>

        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
