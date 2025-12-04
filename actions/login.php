<?php
session_start();
include "../database/db.php";

if (isset($_POST['email'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $pass = md5($password);

  $q = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
  $sql = mysqli_query($c, $q);
  $res = mysqli_fetch_object($sql);

  if ($res && $res->id) {

    // Set session
    $_SESSION['user_id'] = $res->id;
    $_SESSION['user_email'] = $res->email;
    $_SESSION['user_name'] = $res->firstname . ' ' . $res->lastname;

    // 🚨 Jika email == admin, pindah ke dashboard admin
    if ($res->email === "admin@gmail.com") {
        echo "Halo Admin, tunggu 2 detik!";
        header("Refresh:2; url=../admin/index.php", true, 303);
        exit;
    }

    // Jika user biasa → redirect ke halaman biasa
    echo 'berhasil login, tunggu 2 detik!';
    header("Refresh:2; url=../index.php", true, 303);
    exit;

  } else {
    echo "Login gagal! email / password salah";
    header("Refresh:2; url=../login.php", true, 303);
    exit;
  }
}
