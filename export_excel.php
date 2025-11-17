<?php
include 'config.php';

// header agar browser download sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=inventaris.xls");

echo "<table border='1'>
<tr>
    <th>ID</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Tanggal Masuk</th>
</tr>";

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
            <td>{$row['harga']}</td>
            <td>{$row['tanggal_masuk']}</td>
          </tr>";
}

echo "</table>";
?>
