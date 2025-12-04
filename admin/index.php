<?php include 'header.php'; ?>

<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
  </div>

  <!-- Content Row -->
  <div class="row">

    <?php
    $q = "select count(*) as total from events";
    $sql = mysqli_query($c, $q);
    $res = mysqli_fetch_object($sql);
    $total = $res->total;
    ?>
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Event yang ada</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total; ?> Acara</div>
            </div>
            <div class="col-auto">
              <i class="fas fa-calendar fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    $q = "select count(*) as total from events where date_e = curdate()";
    $sql = mysqli_query($c, $q);
    $res = mysqli_fetch_object($sql);
    $event_today = $res->total;
    ?>
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Event hari ini</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $event_today; ?> Acara</div>
            </div>
            <div class="col-auto">
              <i class="fas fa-calendar fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
    $q = "select count(*) as total from transaksi";
    $sql = mysqli_query($c, $q);
    $res = mysqli_fetch_object($sql);
    $total_transaksi = $res->total;
    ?>
    <!-- Total Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Transaksi</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_transaksi; ?> Tiket</div>
            </div>
            <div class="col-auto">
              <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
    $q = "select count(*) as total from users";
    $sql = mysqli_query($c, $q);
    $res = mysqli_fetch_object($sql);
    $total_users = $res->total;
    ?>
    <!-- Total Users -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Users</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_users; ?> Pengguna</div>
            </div>
            <div class="col-auto">
              <i class="fas fa-users fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>





  <!-- Content Row -->

  <div class="row">

    <!-- Area Chart -->
    <div class="col-xl-8 col-lg-7">
      <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Transaksi Terbaru</h6>
          <div class="dropdown no-arrow">
            <!-- <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
              <div class="dropdown-header">Dropdown Header:</div>
              <a class="dropdown-item" href="#">Action</a>
              <a class="dropdown-item" href="#">Another action</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#">Something else here</a>
            </div> -->
          </div>
        </div>
        <!-- Card Body -->
        <div class="card-body">
          <?php
          $q = "SELECT u.firstname, u.lastname, e.title, t.jumlah, t.total_harga 
                FROM transaksi t 
                JOIN users u ON t.user_id = u.id 
                JOIN events e ON t.seminar_id = e.id 
                ORDER BY t.id DESC LIMIT 5";
          $recent_transactions = mysqli_query($c, $q);
          ?>
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Event</th>
                  <th>Jumlah</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($recent_transactions)): ?>
                <tr>
                  <td><?= $row['firstname'] . ' ' . $row['lastname'] ?></td>
                  <td><?= $row['title'] ?></td>
                  <td><?= $row['jumlah'] ?> tiket</td>
                  <td>Rp <?= number_format($row['total_harga']) ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-xl-4 col-lg-5">
      <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Event per Kategori</h6>
          <div class="dropdown no-arrow">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
              <div class="dropdown-header">Dropdown Header:</div>
              <a class="dropdown-item" href="#">Action</a>
              <a class="dropdown-item" href="#">Another action</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#">Something else here</a>
            </div>
          </div>
        </div>
        <!-- Card Body -->
        <div class="card-body">
          <?php
          $categories = ['education', 'technology', 'healthy'];
          foreach($categories as $cat):
            $q = "SELECT count(*) as total FROM events WHERE kategori = '$cat'";
            $result = mysqli_query($c, $q);
            $count = mysqli_fetch_object($result)->total;
          ?>
          <div class="mb-3">
            <div class="small mb-1"><?= ucfirst($cat) ?></div>
            <div class="progress">
              <div class="progress-bar" style="width: <?= ($count > 0) ? ($count * 20) : 5 ?>%"><?= $count ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php include 'footer.php'; ?>