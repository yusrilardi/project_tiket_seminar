<?php 
include_once('templates/header.php'); 
include 'database/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['transaksi_id'])) {
    header('location: index.php');
    exit;
}

$transaksi_id = $_GET['transaksi_id'];
$user_id = $_SESSION['user_id'];

// Ambil data transaksi
$q = "SELECT t.*, e.title, e.harga, e.date_e, e.jam 
      FROM transaksi t 
      JOIN events e ON t.seminar_id = e.id 
      WHERE t.id = $transaksi_id AND t.user_id = $user_id";
$result = mysqli_query($c, $q);
$transaksi = mysqli_fetch_object($result);

if (!$transaksi) {
    header('location: index.php');
    exit;
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Pembayaran Tiket</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Detail Event</h5>
                            <p><strong>Event:</strong> <?= $transaksi->title ?></p>
                            <p><strong>Tanggal:</strong> <?= $transaksi->date_e ?></p>
                            <p><strong>Waktu:</strong> <?= $transaksi->jam ?></p>
                            <p><strong>Jumlah Tiket:</strong> <?= $transaksi->jumlah ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5>Detail Pembayaran</h5>
                            <p><strong>Harga per Tiket:</strong> Rp <?= number_format($transaksi->harga) ?></p>
                            <p><strong>Total Bayar:</strong> <span class="h4 text-success">Rp <?= number_format($transaksi->total_harga) ?></span></p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5>Pilih Metode Pembayaran</h5>
                    <form action="actions/process_payment.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="transaksi_id" value="<?= $transaksi_id ?>">
                        
                        <div class="row justify-content-center">
                            <div class="col-md-5 mb-3">
                                <div class="card payment-method" onclick="selectPayment('bank')">
                                    <div class="card-body text-center">
                                        <i class="fas fa-university fa-2x mb-2 text-primary"></i>
                                        <h6>Transfer Bank</h6>
                                        <small class="text-muted">BCA, BNI, Mandiri</small>
                                        <input type="radio" name="payment_method" value="bank" id="bank" hidden>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="card payment-method" onclick="selectPayment('ewallet')">
                                    <div class="card-body text-center">
                                        <i class="fas fa-mobile-alt fa-2x mb-2 text-success"></i>
                                        <h6>E-Wallet</h6>
                                        <small class="text-muted">OVO, GoPay, DANA</small>
                                        <input type="radio" name="payment_method" value="ewallet" id="ewallet" hidden>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Detail Pembayaran -->
                        <div id="payment-details" style="display: none;" class="mt-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div id="bank-details" style="display: none;">
                                        <h6><i class="fas fa-university"></i> Detail Transfer Bank</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Bank BCA</strong><br>
                                                <small>No. Rek: 1234567890<br>
                                                A.n: PT Seminar Indonesia</small>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Bank BNI</strong><br>
                                                <small>No. Rek: 0987654321<br>
                                                A.n: PT Seminar Indonesia</small>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Bank Mandiri</strong><br>
                                                <small>No. Rek: 1122334455<br>
                                                A.n: PT Seminar Indonesia</small>
                                            </div>
                                        </div>
                                        <div class="alert alert-info mt-3">
                                            <small><i class="fas fa-info-circle"></i> Transfer sesuai nominal exact. Konfirmasi pembayaran akan otomatis dalam 1x24 jam.</small>
                                        </div>
                                    </div>
                                    
                                    <div id="ewallet-details" style="display: none;">
                                        <h6><i class="fas fa-mobile-alt"></i> Detail E-Wallet</h6>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>OVO</strong><br>
                                                        <small>No: 081234567890<br>
                                                        A.n: PT Seminar Indonesia</small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>GoPay</strong><br>
                                                        <small>No: 081234567890<br>
                                                        A.n: PT Seminar Indonesia</small>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <strong>DANA</strong><br>
                                                    <small>No: 081234567890<br>
                                                    A.n: PT Seminar Indonesia</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <strong>QR Code</strong><br>
                                                <div style="border: 2px solid #28a745; padding: 10px; display: inline-block;">
                                                    <img src="gambar/qr.jpeg" width="100" height="100">

                                                </div>
                                                <br><small>Scan untuk transfer</small>
                                            </div>
                                        </div>
                                        <div class="alert alert-info mt-3">
                                            <small><i class="fas fa-info-circle"></i> Transfer sesuai nominal exact. Konfirmasi pembayaran akan otomatis dalam 1x24 jam.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Upload Bukti Bayar -->
                        <div id="upload-section" style="display: none;" class="mt-4">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="bukti_bayar">Pilih File Bukti Bayar (JPG, PNG, PDF - Max 2MB)</label>
                                        <input type="file" class="form-control-file" name="bukti_bayar" id="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" required>
                                        <small class="text-muted">Upload screenshot atau foto bukti transfer/pembayaran</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="catatan">Catatan (Opsional)</label>
                                        <textarea class="form-control" name="catatan" id="catatan" rows="2" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg" id="payBtn" disabled>
                                <i class="fas fa-credit-card"></i> Konfirmasi Pembayaran
                            </button>
                            <a href="index.php" class="btn btn-secondary btn-lg ml-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-method {
    cursor: pointer;
    transition: all 0.3s;
}
.payment-method:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.payment-method.selected {
    border: 2px solid #28a745;
    background-color: #f8fff9;
}
</style>

<script>
function selectPayment(method) {
    // Remove selected class from all
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('selected');
    });
    
    // Add selected class to clicked
    event.currentTarget.classList.add('selected');
    
    // Check radio button
    document.getElementById(method).checked = true;
    
    // Show payment details
    document.getElementById('payment-details').style.display = 'block';
    
    // Hide all detail sections first
    document.getElementById('bank-details').style.display = 'none';
    document.getElementById('ewallet-details').style.display = 'none';
    
    // Show relevant detail section
    if (method === 'bank') {
        document.getElementById('bank-details').style.display = 'block';
    } else if (method === 'ewallet') {
        document.getElementById('ewallet-details').style.display = 'block';
    }
    
    // Show upload section
    document.getElementById('upload-section').style.display = 'block';
    
    // Enable pay button
    document.getElementById('payBtn').disabled = false;
}
</script>

<?php include_once('templates/footer.php'); ?>