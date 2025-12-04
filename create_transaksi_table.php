<?php
include 'database/db.php';

// Buat tabel transaksi
$sql = "CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seminar_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1";

if (mysqli_query($c, $sql)) {
    echo "Tabel transaksi berhasil dibuat!";
} else {
    echo "Error: " . mysqli_error($c);
}
?>