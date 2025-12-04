<?php
session_start();
include '../database/db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['transaksi_id'])) {
    header('location: ../index.php');
    exit;
}

$transaksi_id = $_POST['transaksi_id'];
$user_id      = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'];
$catatan = isset($_POST['catatan']) ? $_POST['catatan'] : '';

// =============================
// VALIDASI FILE (WAJIB GAMBAR)
// =============================

if (!isset($_FILES['bukti_bayar']) || $_FILES['bukti_bayar']['error'] !== 0) {
    die("<script>alert('Bukti pembayaran wajib diupload!'); history.back();</script>");
}

// Hanya boleh gambar transfer
$allowed = ['jpg', 'jpeg', 'png'];
$filename = $_FILES['bukti_bayar']['name'];
$filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$filesize = $_FILES['bukti_bayar']['size'];

if (!in_array($filetype, $allowed)) {
    // Jika bukan gambar → langsung tolak transaksi
    mysqli_query($c, "UPDATE transaksi SET status_bayar='ditolak', catatan='Format bukti tidak valid (wajib gambar transfer)' WHERE id=$transaksi_id");

    die("<script>alert('Bukti harus berupa gambar JPG/PNG. Pembayaran ditolak.'); window.location='../my_tickets.php';</script>");
}

// Maksimal 2MB
if ($filesize > 2 * 1024 * 1024) {
    mysqli_query($c, "UPDATE transaksi SET status_bayar='ditolak', catatan='Ukuran bukti terlalu besar (max 2MB)' WHERE id=$transaksi_id");
    die("<script>alert('Ukuran file maksimal 2MB! Pembayaran ditolak.'); window.location='../my_tickets.php';</script>");
}


// =============================
// UPLOAD FILE
// =============================
$newname = 'bukti_' . $transaksi_id . '_' . time() . '.' . $filetype;
$upload_path = '../uploads/' . $newname;

if (!move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $upload_path)) {
    die("<script>alert('Gagal upload bukti.'); history.back();</script>");
}


// =============================
// PASTIKAN KOLOM ADA
// =============================
mysqli_query($c, "ALTER TABLE transaksi 
    ADD COLUMN IF NOT EXISTS bukti_bayar VARCHAR(255),
    ADD COLUMN IF NOT EXISTS catatan TEXT,
    ADD COLUMN IF NOT EXISTS status_bayar VARCHAR(50)");


// =============================
// UPDATE TRANSAKSI MENUNGGU VERIFIKASI ADMIN
// =============================
$q = "UPDATE transaksi 
      SET bukti_bayar='$newname',
          catatan='$catatan',
          status_bayar='menunggu_verifikasi',
          payment_method='$payment_method'
      WHERE id = $transaksi_id AND user_id = $user_id";

mysqli_query($c, $q);


// =============================
// NOTIFIKASI & REDIRECT
// =============================
echo "<script>
    alert('Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    window.location='../my_tickets.php';
</script>";

