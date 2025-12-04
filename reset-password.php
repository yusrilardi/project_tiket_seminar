<?php
include "database/db.php";

if (!isset($_GET['token'])) {
    echo "Token tidak valid";
    exit;
}

$token = $_GET['token'];

// cek token
$q = mysqli_query($c, "SELECT * FROM users WHERE reset_token='$token'");
$user = mysqli_fetch_object($q);

if (!$user) {
    echo "Token tidak valid!";
    exit;
}

// cek apakah token sudah expired
if (strtotime($user->reset_token_expire) < time()) {
    echo "Token sudah kadaluarsa!";
    exit;
}
?>

<?php include_once('templates/header.php'); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-4 mx-auto">

            <h4 class="text-center">Buat Password Baru</h4>

            <form action="actions/save-new-password.php" method="POST">
                <input type="hidden" name="token" value="<?= $token ?>">

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-success btn-block" type="submit">Simpan Password</button>
            </form>

        </div>
    </div>
</div>

<?php include_once('templates/footer.php'); ?>