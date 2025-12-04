<?php
include '../database/db.php';
require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require '../vendor/phpmailer/phpmailer/src/SMTP.php';
require '../vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['email'])) {

    $email = $_POST['email'];

    // Cek user
    $q = "SELECT * FROM users WHERE email='$email'";
    $sql = mysqli_query($c, $q);
    $user = mysqli_fetch_object($sql);

    if (!$user) {
        echo "Email tidak ditemukan!";
        exit;
    }

    // Generate token
    $token = bin2hex(random_bytes(32));
    $expire = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $q2 = "UPDATE users SET reset_token='$token', reset_token_expire='$expire' WHERE email='$email'";
    mysqli_query($c, $q2);

    // Link reset
    $link = "http://localhost/PRPL2019-Tiket-Seminar-master/reset-password.php?token=$token";

    // Kirim email via PHPMailer
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // Email Gmail kamu
        $mail->Username   = 'randfcyber@gmail.com';
        $mail->Password   = 'rfwj wpkp ndop piut'; // BUKAN password Gmail biasa 
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('EMAIL_KAMU@gmail.com', 'Reset Password');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Link Reset Password';
        $mail->Body    = "Klik link berikut untuk reset password:<br><br>
                          <a href='$link'>$link</a>";

        $mail->send();
        echo "Link reset sudah dikirim ke email Anda.";
        header("Refresh:2; url=../login.php");
        exit;
    } catch (Exception $e) {
        echo "Gagal mengirim email. Error: {$mail->ErrorInfo}";
    }
}
