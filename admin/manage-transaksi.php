<?php include 'header.php'; ?>
<?php include '../database/db.php'; ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Transaksi</h1>

    <?php
    $q = "SELECT t.*, u.firstname, u.lastname, e.title 
          FROM transaksi t
          JOIN users u ON t.user_id = u.id
          JOIN events e ON t.seminar_id = e.id
          ORDER BY t.id DESC";
    $sql = mysqli_query($c, $q);
    ?>

    <div class="table-responsive">

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                Aksi berhasil dijalankan.
            </div>
        <?php endif; ?>

        <table class="table table-bordered table-sm">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Pengguna</th>
                    <th>Event</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Bukti</th> <!-- TAMBAHAN -->
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($t = mysqli_fetch_object($sql)): ?>
                    <tr>
                        <td><?= $t->id ?></td>
                        <td><?= $t->firstname . ' ' . $t->lastname ?></td>
                        <td><?= $t->title ?></td>
                        <td><?= $t->jumlah ?> tiket</td>
                        <td>Rp <?= number_format($t->total_harga) ?></td>

                        <!-- ========================= -->
                        <!--    TAMPILAN BUKTI GAMBAR   -->
                        <!-- ========================= -->
                        <td>
                            <?php if (!empty($t->bukti_bayar)): ?>
                                <a href="../uploads/<?= $t->bukti_bayar ?>" target="_blank">
                                    <img src="../uploads/<?= $t->bukti_bayar ?>" 
                                         width="70" height="70" 
                                         style="object-fit: cover; border-radius:5px;">
                                </a>
                            <?php else: ?>
                                <span class="text-muted">- belum upload -</span>
                            <?php endif; ?>
                        </td>

                        <!-- STATUS -->
                        <td>
                            <?php if ($t->status == "pending"): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php elseif ($t->status == "approved"): ?>
                                <span class="badge badge-success">Approved</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Rejected</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="transaksi-action.php?id=<?= $t->id ?>&aksi=approve" class="btn btn-success btn-sm">Terima</a>
                            <a href="transaksi-action.php?id=<?= $t->id ?>&aksi=reject" class="btn btn-danger btn-sm">Tolak</a>
                            <a href="transaksi-action.php?id=<?= $t->id ?>&aksi=delete" class="btn btn-secondary btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>

        </table>
    </div>

</div>

<?php include 'footer.php'; ?>
