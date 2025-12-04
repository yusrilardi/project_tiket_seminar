<?php
include '../database/db.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi == "approve") {

    // ADMIN MENGUBAH status_bayar MENJADI LUNAS
    $q = "UPDATE transaksi 
          SET status='approved',
              status_bayar='lunas'
          WHERE id=$id";
} elseif ($aksi == "reject") {

    // ADMIN MENGUBAH status_bayar MENJADI DITOLAK
    $q = "UPDATE transaksi 
          SET status='rejected',
              status_bayar='ditolak'
          WHERE id=$id";
} elseif ($aksi == "delete") {

    $q = "DELETE FROM transaksi WHERE id=$id";
}

if (mysqli_query($c, $q)) {
    header("Location: manage-transaksi.php?msg=success");
} else {
    header("Location: manage-transaksi.php?msg=error");
}
