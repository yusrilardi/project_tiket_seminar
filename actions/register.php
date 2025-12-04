<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>

<?php
include '../database/db.php';
if (isset($_POST['register'])) {

  $first = $_POST['firstname'];
  $last = $_POST['lastname'] ?? "";
  $email = $_POST['email'];
  $password = $_POST['password'];
  $pass = md5($password);

  // QUERY YANG BENAR
  $q = "INSERT INTO users (firstname, lastname, email, password) 
        VALUES ('$first', '$last', '$email', '$pass')";

  if (mysqli_query($c, $q)) {

    echo "<script>
            Swal.fire('Yeah!', 'Your account registered!', 'success');
          </script>";

    header("Refresh:3; url=../index.php", true, 303);
    exit;

  } else {

    echo "<script>
            Swal.fire('Ouch!', 'Something wrong with your account!', 'error');
          </script>";

    header("Refresh:3; url=../index.php", true, 303);
    exit;

  }
}
?>
