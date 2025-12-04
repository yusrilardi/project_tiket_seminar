<?php include 'header.php'; ?>
<?php
// Buat tabel lokasi jika belum ada
$create_table = "CREATE TABLE IF NOT EXISTS lokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(50) NOT NULL,
    keterangan TEXT
)";
mysqli_query($c, $create_table);

// Insert default data jika tabel kosong
$check = mysqli_query($c, "SELECT COUNT(*) as total FROM lokasi");
if (mysqli_fetch_object($check)->total == 0) {
    $defaults = [
        ['jakarta', 'DKI Jakarta'],
        ['bogor', 'Kota Bogor'],
        ['depok', 'Kota Depok'],
        ['tangerang', 'Kota Tangerang'],
        ['bekasi', 'Kota Bekasi']
    ];
    foreach ($defaults as $loc) {
        mysqli_query($c, "INSERT INTO lokasi (nama_lokasi, keterangan) VALUES ('$loc[0]', '$loc[1]')");
    }
}

// Proses CRUD
if ($_POST) {
    if (isset($_POST['tambah'])) {
        $nama = $_POST['nama_lokasi'];
        $ket = $_POST['keterangan'];
        mysqli_query($c, "INSERT INTO lokasi (nama_lokasi, keterangan) VALUES ('$nama', '$ket')");
        echo "<script>alert('Lokasi berhasil ditambahkan!');</script>";
    }
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama_lokasi'];
        $ket = $_POST['keterangan'];
        mysqli_query($c, "UPDATE lokasi SET nama_lokasi='$nama', keterangan='$ket' WHERE id=$id");
        echo "<script>alert('Lokasi berhasil diupdate!');</script>";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($c, "DELETE FROM lokasi WHERE id=$id");
    echo "<script>alert('Lokasi berhasil dihapus!'); window.location.href='kelola_lokasi.php';</script>";
}

$lokasi = mysqli_query($c, "SELECT * FROM lokasi ORDER BY nama_lokasi");
?>

<div class="container-fluid">
    <h1 class="h3 mb-0 text-gray-800">Kelola Lokasi</h1>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Tambah Lokasi</h6>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Nama Lokasi</label>
                            <input type="text" name="nama_lokasi" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control">
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Lokasi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Lokasi</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($lokasi)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['nama_lokasi'] ?></td>
                                <td><?= $row['keterangan'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editLokasi(<?= $row['id'] ?>, '<?= $row['nama_lokasi'] ?>', '<?= $row['keterangan'] ?>')">Edit</button>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Lokasi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Nama Lokasi</label>
                        <input type="text" name="nama_lokasi" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" id="edit_ket" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editLokasi(id, nama, ket) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_ket').value = ket;
    $('#editModal').modal('show');
}
</script>

</div>
<?php include 'footer.php'; ?>