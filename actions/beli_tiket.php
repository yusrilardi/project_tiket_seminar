<?php
session_start();
include '../database/db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  echo "<script>
    alert('Silakan login terlebih dahulu!');
    window.location.href = '../login.php';
  </script>";
  exit;
}

if (isset($_POST['jumlah'])) {
  $user_id = $_SESSION['user_id'];
  $jumlah = $_POST['jumlah'];
  $seminar_id = $_POST['seminar_id'];

  $q = "select harga from events where id = $seminar_id";
  $sql = mysqli_query($c, $q);
  $result = mysqli_fetch_object($sql);
  $harga = $result->harga;

  $total_harga = $jumlah * $harga;

  $q = "insert into transaksi (seminar_id, user_id, jumlah, total_harga) values ($seminar_id, $user_id, $jumlah, $total_harga)";
  if (mysqli_query($c, $q)) {
    $transaksi_id = mysqli_insert_id($c);
    echo "<script>
      alert('Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');
      window.location.href = '../payment.php?transaksi_id=$transaksi_id';
    </script>";
  } else {
    echo "<script>
      alert('Gagal membuat pesanan. Silakan coba lagi.');
      window.history.back();
    </script>";
  }
}