<?php
include "../database/db.php";

if (isset($_POST['token'])) {
    $token = $_POST['token'];
    $password = md5($_POST['password']);

    // cari user berdasarkan token
    $q = mysqli_query($c, "SELECT * FROM users WHERE reset_token='$token'");
    $user = mysqli_fetch_object($q);

    if (!$user) {
        echo "Token salah!";
        exit;
    }

    // update password
    mysqli_query($c, 
    "UPDATE users SET password='$password', reset_token=NULL, reset_token_expire=NULL WHERE reset_token='$token'");

    echo "Password berhasil diperbarui!";
    header("Refresh:2; url=../login.php");
    exit;
}
?>
