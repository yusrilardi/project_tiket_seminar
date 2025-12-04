<?php include_once('templates/header.php'); ?>

<div class="container py-5">
    <div class="row py-2">
        <div class="col-lg-4 mx-auto">
            <h4 class="text-center mb-3">Reset Password</h4>

            <form action="actions/send-reset.php" method="POST">
                <div class="form-group">
                    <label>Email Anda</label>
                    <input type="email" name="email" class="form-control" required placeholder="Masukkan email Anda">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Kirim Link Reset</button>
            </form>
        </div>
    </div>
</div>

<?php include_once('templates/footer.php'); ?>