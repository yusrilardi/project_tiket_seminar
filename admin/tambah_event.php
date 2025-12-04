<?php include 'header.php'; ?>
<?php
if ($_POST) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $waktu_awal = $_POST['waktu_awal'];
    $waktu_akhir = $_POST['waktu_akhir'];
    $price = $_POST['price'];
    $kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $detail = $_POST['detail'];
    
    // Handle file upload
    $image_url = 'gambar/seminar1.jpg'; // default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newname = 'event_' . time() . '.' . $filetype;
            $upload_path = 'foto/' . $newname;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_url = $newname;
            }
        }
    }
    
    $q = "INSERT INTO events (title, description, image_url, date_e, lokasi, kategori, jam, harga, jam_akhir, detail_lokasi) 
          VALUES ('$title', '$description', '$image_url', '$date', '$lokasi', '$kategori', '$waktu_awal', '$price', '$waktu_akhir', '$detail')";
    
    if (mysqli_query($c, $q)) {
        echo "<script>
            alert('Event berhasil ditambahkan!');
            window.location.href = 'tambah_event.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan event: " . mysqli_error($c) . "');
        </script>";
    }
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Event</h1>
    <!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
  </div>
  <!-- Content Row -->

  <div class="row">
    <!-- Form tambah event -->
    <div class="col-xl-9 col-lg-8 mx-auto">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Tambah Event Baru</h6>
        </div>
        <div class="card-body">
          <form class="user" action="tambah_event.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label for="title">Judul</label>
              <input type="text" class="form-control form-control-user" name="title" id="title">
            </div>
            <div class="form-group">
              <label for="description">Deskripsi</label>
              <textarea name="description" id="description" cols="30" rows="10" class="form-control"></textarea>
            </div>
            <div class="row">
              <div class="col-xl-4 col-lg-4">
                <div class="form-group">
                  <label for="tanggal">Tanggal</label>
                  <input type="date" name="date" class="form-control" id="tanggal">
                </div>
              </div>
              <div class="col-xl-4 col-lg-4">
                <div class="form-group">
                  <label for="waktu_awal">Jam Mulai</label>
                  <input type="time" name="waktu_awal" class="form-control" id="waktu_awal">
                </div>
              </div>
              <div class="col-xl-4 col-lg-4">
                <div class="form-group">
                  <label for="waktu_akhir">Jam Berakhir</label>
                  <input type="time" name="waktu_akhir" class="form-control" id="waktu_akhir">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-xl-6 col-lg-6">
                <div class="form-group">
                  <label for="kategori">Kategori</label>
                  <select name="kategori" id="kategori" class="form-control">
                    <option value="education">Education</option>
                    <option value="technology">Technology</option>
                    <option value="healthy">Health and Beauty</option>
                  </select>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6">
                <div class="form-group">
                  <label for="lokasi">Lokasi</label>
                  <select name="lokasi" id="lokasi" class="form-control">
                    <option value="jakarta">Jakarta</option>
                    <option value="bogor">Bogor</option>
                    <option value="depok">Depok</option>
                    <option value="tangerang">Tangerang</option>
                    <option value="bekasi">Bekasi</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="price">Harga</label>
              <input type="number" min="0" class="form-control form-control-user" name="price" id="price">
            </div>
            <div class="form-group">
              <label for="image">Gambar Event</label>
              <input type="file" class="form-control-file" name="image" id="image" accept=".jpg,.jpeg,.png">
              <small class="text-muted">Upload gambar JPG/PNG (max 2MB)</small>
            </div>
            <div class="form-group">
              <label for="detail">Detail Lokasi</label>
              <textarea name="detail" id="detail" cols="30" rows="7" class="form-control"></textarea>
            </div>
            <br>
            <button type="submit" class="btn btn-primary btn-user btn-block">
              Simpan Event
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php include 'footer.php'; ?>