<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'database/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('location: index.php');
    exit;
}

$transaksi_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil data transaksi
$q = "SELECT t.*, e.title, e.description, e.date_e, e.jam, e.jam_akhir, e.lokasi, e.detail_lokasi, u.firstname, u.lastname, u.email
      FROM transaksi t 
      JOIN events e ON t.seminar_id = e.id 
      JOIN users u ON t.user_id = u.id
      WHERE t.id = $transaksi_id AND t.user_id = $user_id";
$result = mysqli_query($c, $q);
$ticket = mysqli_fetch_object($result);

if (!$ticket) {
    header('location: index.php');
    exit;
}

// Set header untuk PDF
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tiket - <?= $ticket->title ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px;
            background: #f8f9fa;
        }
        .ticket {
            background: white;
            border: 2px solid #007bff;
            border-radius: 10px;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #007bff;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .title {
            color: #007bff;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }
        .subtitle {
            color: #6c757d;
            margin: 5px 0;
        }
        .content {
            display: flex;
            justify-content: space-between;
        }
        .left, .right {
            width: 48%;
        }
        .info-row {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .label {
            font-weight: bold;
            color: #495057;
        }
        .value {
            color: #212529;
        }
        .qr-section {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #007bff;
        }
        .ticket-id {
            background: #007bff;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }
        @media print {
            body { margin: 0; background: white; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Cetak Tiket
        </button>
        <a href="my_tickets.php" style="background: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; margin-left: 10px;">
            Kembali
        </a>
    </div>

    <div class="ticket">
        <div class="header">
            <h1 class="title">TIKET SEMINAR</h1>
            <p class="subtitle">E-Ticket Confirmation</p>
            <div class="ticket-id">ID: #<?= str_pad($ticket->id, 6, '0', STR_PAD_LEFT) ?></div>
        </div>

        <div class="content">
            <div class="left">
                <div class="info-row">
                    <div class="label">Event:</div>
                    <div class="value"><?= $ticket->title ?></div>
                </div>
                <div class="info-row">
                    <div class="label">Tanggal:</div>
                    <div class="value"><?= date('d F Y', strtotime($ticket->date_e)) ?></div>
                </div>
                <div class="info-row">
                    <div class="label">Waktu:</div>
                    <div class="value"><?= $ticket->jam ?> - <?= $ticket->jam_akhir ?></div>
                </div>
                <div class="info-row">
                    <div class="label">Lokasi:</div>
                    <div class="value"><?= $ticket->detail_lokasi ?>, <?= ucfirst($ticket->lokasi) ?></div>
                </div>
            </div>

            <div class="right">
                <div class="info-row">
                    <div class="label">Nama:</div>
                    <div class="value"><?= $ticket->firstname ?> <?= $ticket->lastname ?></div>
                </div>
                <div class="info-row">
                    <div class="label">Email:</div>
                    <div class="value"><?= $ticket->email ?></div>
                </div>
                <div class="info-row">
                    <div class="label">Jumlah Tiket:</div>
                    <div class="value"><?= $ticket->jumlah ?> Tiket</div>
                </div>
                <div class="info-row">
                    <div class="label">Total Bayar:</div>
                    <div class="value">Rp <?= number_format($ticket->total_harga) ?></div>
                </div>
            </div>
        </div>

        <div class="qr-section">
            <p><strong>Tunjukkan tiket ini saat masuk event</strong></p>
            <div style="border: 2px solid #007bff; padding: 20px; display: inline-block; margin: 10px;">
                <div style="font-family: monospace; font-size: 12px;">
                    TICKET-<?= strtoupper(substr(md5($ticket->id . $ticket->user_id), 0, 8)) ?>
                </div>
            </div>
            <p style="font-size: 12px; color: #6c757d;">
                Tiket ini valid untuk <?= $ticket->jumlah ?> orang<br>
                Dicetak pada: <?= date('d F Y H:i') ?>
            </p>
        </div>
    </div>
</body>
</html>