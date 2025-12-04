<?php
include 'database/db.php';

// Tambah kolom status_bayar ke tabel transaksi
$sql = "ALTER TABLE transaksi ADD COLUMN status_bayar ENUM('pending', 'paid', 'failed') DEFAULT 'pending'";
if (mysqli_query($c, $sql)) {
    echo "Kolom status_bayar berhasil ditambahkan!<br>";
    echo "Status pembayaran:<br>";
    echo "- pending: Belum bayar<br>";
    echo "- paid: Sudah bayar<br>";
    echo "- failed: Gagal bayar<br>";
} else {
    echo "Error: " . mysqli_error($c);
}
?>