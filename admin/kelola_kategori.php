<?php include 'header.php'; ?>
<?php
// Buat tabel kategori jika belum ada
$create_table = "CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT
)";
mysqli_query($c, $create_table);

// Insert default data jika tabel kosong
$check = mysqli_query($c, "SELECT COUNT(*) as total FROM kategori");
if (mysqli_fetch_object($check)->total == 0) {
    $defaults = [
        ['education', 'Kategori untuk acara pendidikan dan pelatihan'],
        ['technology', 'Kategori untuk acara teknologi dan IT'],
        ['healthy', 'Kategori untuk acara kesehatan dan kecantikan']
    ];
    foreach ($defaults as $cat) {
        mysqli_query($c, "INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('$cat[0]', '$cat[1]')");
    }
}

// Proses CRUD
if ($_POST) {
    if (isset($_POST['tambah'])) {
        $nama = $_POST['nama_kategori'];
        $desc = $_POST['deskripsi'];
        mysqli_query($c, "INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('$nama', '$desc')");
        echo "<script>alert('Kategori berhasil ditambahkan!');</script>";
    }
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama_kategori'];
        $desc = $_POST['deskripsi'];
        mysqli_query($c, "UPDATE kategori SET nama_kategori='$nama', deskripsi='$desc' WHERE id=$id");
        echo "<script>alert('Kategori berhasil diupdate!');</script>";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($c, "DELETE FROM kategori WHERE id=$id");
    echo "<script>alert('Kategori berhasil dihapus!'); window.location.href='kelola_kategori.php';</script>";
}

$kategori = mysqli_query($c, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<div class="container-fluid">
    <h1 class="h3 mb-0 text-gray-800">Kelola Kategori</h1>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Tambah Kategori</h6>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($kategori)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= ucfirst($row['nama_kategori']) ?></td>
                                <td><?= $row['deskripsi'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editKategori(<?= $row['id'] ?>, '<?= $row['nama_kategori'] ?>', '<?= addslashes($row['deskripsi']) ?>')">Edit</button>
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
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit_desc" class="form-control" rows="3"></textarea>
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
function editKategori(id, nama, desc) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_desc').value = desc;
    $('#editModal').modal('show');
}
</script>

</div>
<?php include 'footer.php'; ?>