<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="stylesheet" href="./assets/style.css">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>
  <title>Seminar</title>
</head>

<body>
  <nav style="background: #3f3f3f !important;" class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
      <a class="navbar-brand text-white" href="./index.php">Seminar</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="./events.php?category=all&location=jabodetabek" class="nav-link text-white"><i class="fas fa-calendar"></i> Events</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="./my_tickets.php" class="nav-link text-white"><i class="fas fa-ticket-alt"></i> Tiket Saya</a></li>
          <li><span class="nav-link text-white"><i class="fas fa-user"></i> <?= $_SESSION['user_name'] ?></span></li>
          <li><a href="./actions/logout.php" class="nav-link text-white"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        <?php else: ?>
          <li><a href="./register.php" class="nav-link text-white"><i class="fas fa-user-plus"></i> Sign up</a></li>
          <li><a href="./login.php" class="nav-link text-white"><i class="fas fa-sign-in-alt"></i> Log in</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>