<?php
include 'database/db.php';
session_start();

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan di URL");
}

$id = intval($_GET['id']);


if ($_POST) {
    $file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    $folder = "bukti/";
    $path = $folder . time() . "_" . $file;

    move_uploaded_file($tmp, $path);

    // DEBUG—cek query UPDATE-nya
    $q = "UPDATE transaksi 
          SET bukti_bayar='$path', status_bayar='menunggu_verifikasi'
          WHERE id=$id";

    echo $q;   // <<< tampilkan hasil query
    exit;      // <<< stop agar tidak redirect
               
    // NORMALNYA (matikan sementara saat debug)
    mysqli_query($c, $q);

    header("location: my_tickets.php?upload=success");
    exit;
}
?>
