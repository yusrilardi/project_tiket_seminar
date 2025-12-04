<?php
include 'database/db.php';

// Hapus semua transaksi dummy (opsional - hati-hati!)
echo "<h3>Pilih aksi:</h3>";
echo "<a href='?action=clear_all' onclick='return confirm(\"Yakin hapus SEMUA transaksi?\")' style='background: red; color: white; padding: 10px; text-decoration: none; margin: 5px;'>Hapus SEMUA Transaksi</a><br><br>";

if (isset($_GET['action']) && $_GET['action'] == 'clear_all') {
    $q = "DELETE FROM transaksi";
    if (mysqli_query($c, $q)) {
        echo "Semua transaksi berhasil dihapus!<br>";
    } else {
        echo "Error: " . mysqli_error($c) . "<br>";
    }
}

// Tampilkan transaksi yang ada
$q = "SELECT t.*, u.email, e.title FROM transaksi t 
      JOIN users u ON t.user_id = u.id 
      JOIN events e ON t.seminar_id = e.id 
      ORDER BY t.id DESC";
$result = mysqli_query($c, $q);

echo "<h3>Transaksi yang ada:</h3>";
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>User</th><th>Event</th><th>Jumlah</th><th>Total</th><th>Aksi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['title'] . "</td>";
        echo "<td>" . $row['jumlah'] . "</td>";
        echo "<td>Rp " . number_format($row['total_harga']) . "</td>";
        echo "<td><a href='?delete=" . $row['id'] . "' onclick='return confirm(\"Hapus transaksi ini?\")'>Hapus</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada transaksi.";
}

// Hapus transaksi individual
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $q = "DELETE FROM transaksi WHERE id = $id";
    if (mysqli_query($c, $q)) {
        echo "<script>alert('Transaksi berhasil dihapus!'); window.location.href = 'clear_dummy_data.php';</script>";
    }
}
?>