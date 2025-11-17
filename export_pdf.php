<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export PDF</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #ddd; }
        body { font-family: Arial; }
    </style>
</head>
<body onload="window.print()">

<h2>Laporan Inventaris Barang</h2>

<table>
<tr>
    <th>ID</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Tanggal Masuk</th>
</tr>

<?php
$q = mysqli_query($conn, "SELECT barang.*, kategori.nama_kategori 
                          FROM barang 
                          JOIN kategori ON barang.kategori_id=kategori.id
                          ORDER BY id ASC");

while ($row = mysqli_fetch_assoc($q)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nama_barang']}</td>
            <td>{$row['nama_kategori']}</td>
            <td>{$row['jumlah_stok']}</td>
            <td>Rp " . number_format($row['harga']) . "</td>
            <td>{$row['tanggal_masuk']}</td>
          </tr>";
}
?>

</table>

</body>
</html>
