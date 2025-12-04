<?php
include_once('templates/header.php');
include 'database/db.php';

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
// Cek apakah kolom status_bayar ada
$check_column = mysqli_query($c, "SHOW COLUMNS FROM transaksi LIKE 'status_bayar'");
$has_status = mysqli_num_rows($check_column) > 0;

if ($has_status) {
    $q = "SELECT t.*, e.title, e.date_e, e.jam, e.lokasi 
          FROM transaksi t 
          JOIN events e ON t.seminar_id = e.id 
          WHERE t.user_id = $user_id 
          ORDER BY t.id DESC";
} else {
    $q = "SELECT t.id, t.seminar_id, t.user_id, t.jumlah, t.total_harga, e.title, e.date_e, e.jam, e.lokasi, 'pending' as status_bayar
          FROM transaksi t 
          JOIN events e ON t.seminar_id = e.id 
          WHERE t.user_id = $user_id 
          ORDER BY t.id DESC";
}
$result = mysqli_query($c, $q);
?>

<div class="container py-5">
    <h2 class="mb-4">Tiket Saya</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row">
            <?php while ($ticket = mysqli_fetch_object($result)): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="mb-0"><?= $ticket->title ?></h5>

                            <?php
                            $statusDB = strtolower(trim($ticket->status_bayar ?? ''));

                            if ($statusDB == "lunas") {
                                echo '<span class="badge badge-success">Lunas</span>';
                            } elseif ($statusDB == "menunggu_verifikasi") {
                                echo '<span class="badge badge-warning">Menunggu Verifikasi</span>';
                            } elseif ($statusDB == "pending" || $statusDB == "" || $statusDB == null) {
                                echo '<span class="badge badge-danger">Belum Lunas</span>';
                            } else {
                                echo '<span class="badge badge-secondary">Status Tidak Dikenal (' . htmlspecialchars($ticket->status_bayar) . ')</span>';
                            }

                            ?>

                        </div>



                        <div class="card-body">
                            <p><strong>Tanggal:</strong> <?= $ticket->date_e ?></p>
                            <p><strong>Waktu:</strong> <?= $ticket->jam ?></p>
                            <p><strong>Lokasi:</strong> <?= $ticket->lokasi ?></p>
                            <p><strong>Jumlah Tiket:</strong> <?= $ticket->jumlah ?></p>
                            <p><strong>Total:</strong> Rp <?= number_format($ticket->total_harga) ?></p>

                            <?php
                            $statusDB = strtolower(trim($ticket->status_bayar));
                            

                            if ($statusDB == "lunas"): ?>
                                <a href="print_ticket.php?id=<?= $ticket->id ?>" class="btn btn-success" target="_blank">
                                    <i class="fas fa-print"></i> Cetak Tiket
                                </a>

                            <?php elseif ($statusDB == "menunggu_verifikasi"): ?>
                                <button class="btn btn-warning" disabled>
                                    <i class="fas fa-clock"></i> Menunggu Verifikasi Admin
                                </button>

                            <?php else: ?>
                                <a href="payment.php?transaksi_id=<?= $ticket->id ?>" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                                </a>
                            <?php endif; ?>




                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-ticket-alt fa-5x text-muted mb-3"></i>
            <h4>Belum ada tiket</h4>
            <p class="text-muted">Anda belum membeli tiket apapun.</p>
            <a href="events.php?category=all&location=jabodetabek" class="btn btn-primary">
                Lihat Event
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include_once('templates/footer.php'); ?>