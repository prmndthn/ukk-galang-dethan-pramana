<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #0a0a0a;
            color: #f5e8b8;
            font-family: "Poppins", sans-serif;
        }

        /* Carbon Fiber Background */
        .card {
            border-radius: 18px;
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

        /* Table Head Lamborghini */
        .table thead {
            background: linear-gradient(90deg, #d4af37, #ffcf40);
            color: #000;
            font-weight: bold;
            text-shadow: 0 0 6px rgba(255, 240, 150, 0.8);
        }
        table {
            color: #f5e8b8;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.12);
        }

        /* Lamborghini Gold Button */
        .btn-custom {
            background: linear-gradient(135deg, #d4af37, #b8860b);
            border: none;
            color: #000 !important;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 10px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            box-shadow: 0 0 12px rgba(212, 175, 55, 0.45),
                        inset 0 0 12px rgba(255, 240, 150, 0.4);
            transition: 0.3s ease-in-out;
        }
        .btn-custom:hover {
            transform: translateY(-3px) scale(1.07);
            background: linear-gradient(135deg, #ffcf40, #d4af37);
            box-shadow: 0 0 18px rgba(255, 215, 100, 0.9),
                        inset 0 0 15px rgba(255, 245, 200, 0.7);
        }

        .text-primary {
            color: #ffcf40 !important;
            text-shadow: 0 0 10px rgba(255, 215, 100, 0.8);
            font-weight: 800;
        }

        /* Input Lamborghini Style */
        input, select {
            background: #111 !important;
            color: #f5e8b8 !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
            font-weight: 500;
        }
        input::placeholder {
            color: #c5b780 !important;
        }

        /* Golden Badge */
        .badge {
            padding: 7px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
        }
        .badge.bg-info {
            background: linear-gradient(135deg, #d4af37, #b8860b) !important;
            color: #000;
        }
        .badge.bg-warning {
            background: linear-gradient(135deg, #ffcf40, #d4af37) !important;
            color: #000 !important;
        }

        /* Style for the chart */
        .chart-container {
            max-width: 800px;
            margin: 30px auto;
        }
    </style>
</head>

<body class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">📦 Inventaris Barang</h2>
    <div>
        <a href="add.php" class="btn btn-custom">➕ Tambah Barang</a>
        <a href="categories.php" class="btn btn-custom">⚙ Kelola Kategori</a>
    </div>
</div>

<!-- FILTER -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control"
                       placeholder="🔍 Cari nama barang..."
                       value="<?= $_GET['search'] ?? '' ?>">
            </div>

            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">📁 Semua Kategori</option>
                    <?php
                    $qKategori = mysqli_query($conn, "SELECT * FROM kategori");
                    while ($k = mysqli_fetch_assoc($qKategori)) {
                        $selected = ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : '';
                        echo "<option value='{$k['id']}' $selected>{$k['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4">
                <button class="btn btn-custom w-100">🔎 Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- CHART -->
<div class="card shadow mb-4 chart-container">
    <div class="card-body">
        <canvas id="stockChart"></canvas>
    </div>
</div>

<!-- EXPORT BUTTONS -->
<div class="mb-3 text-end">
    <a href="export_excel.php" class="btn btn-custom me-2">📊 Export Excel<a>
    <a href="export_pdf.php" class="btn btn-custom">📄 Export PDF<a>
</div>

<!-- TABLE -->
<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-striped table-hover text-center">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Tgl Masuk</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $search = $_GET['search'] ?? '';
            $kategori = $_GET['kategori'] ?? '';

            $sql = "SELECT barang.*, kategori.nama_kategori FROM barang 
                    JOIN kategori ON barang.kategori_id=kategori.id 
                    WHERE nama_barang LIKE '%$search%'";

            if ($kategori) {
                $sql .= " AND kategori_id='$kategori'";
            }

            $sql .= " ORDER BY tanggal_masuk DESC";
            $q = mysqli_query($conn, $sql);

            // Data untuk grafik
            $labels = [];
            $stockData = [];

            while ($row = mysqli_fetch_assoc($q)) :
                $labels[] = $row['nama_barang'];
                $stockData[] = (int)$row['jumlah_stok'];
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td class="fw-bold"><?= $row['nama_barang'] ?></td>
                    <td><span class="badge bg-info"><?= $row['nama_kategori'] ?></span></td>
                    <td><span class="badge bg-warning text-dark"><?= $row['jumlah_stok'] ?></span></td>
                    <td class="text-success fw-bold">Rp <?= number_format($row['harga']) ?></td>
                    <td><?= date("d-m-Y", strtotime($row['tanggal_masuk'])) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-custom btn-sm">✏ Edit</a>
                        <a onclick="return confirm('Yakin ingin menghapus?')"
                           href="delete.php?id=<?= $row['id'] ?>" class="btn btn-custom btn-sm">🗑 Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>
    </div>
</div>

<!-- Chart.js Script -->
<script>
    // Siapkan data untuk grafik stok
    var ctx = document.getElementById('stockChart').getContext('2d');
    var stockChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: '📊 Jumlah Stok Barang',
                data: <?php echo json_encode($stockData); ?>,
                backgroundColor: 'rgba(79, 195, 247, 0.8)', // Biru muda
                borderColor: 'rgba(79, 195, 247, 1)',
                borderWidth: 2,
                hoverBackgroundColor: 'rgba(144, 224, 239, 1)',
                hoverBorderColor: '#fff'
            }]
        },
        options: {
            plugins: {
                legend: {
                    labels: {
                        color: '#ffcf40',
                        font: { size: 14, weight: 'bold' }
                    }
                },
                title: {
                    display: true,
                    text: '📦 Grafik Stok Barang',
                    color: '#ffcf40',
                    font: { size: 18, weight: 'bold' }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 15, 15, 0.9)',
                    titleColor: '#ffcf40',
                    bodyColor: '#fff'
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#f5e8b8',
                        font: { size: 12 }
                    },
                    grid: { color: 'rgba(255, 215, 100, 0.1)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#f5e8b8',
                        font: { size: 12 }
                    },
                    grid: { color: 'rgba(255, 215, 100, 0.1)' }
                }
            }
        }
    });
</script>

</body>
</html>