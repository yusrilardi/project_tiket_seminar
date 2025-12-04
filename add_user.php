<?php
include 'database/db.php';

// Tambah user baru dengan password 'admin'
$email = 'admin@test.com';
$password = md5('admin'); // 21232f297a57a5a743894a0e4a801fc3
$firstname = 'Admin';
$lastname = 'Test';

$q = "INSERT INTO users (firstname, lastname, email, password) VALUES ('$firstname', '$lastname', '$email', '$password')";
$result = mysqli_query($c, $q);

if ($result) {
    echo "User berhasil ditambahkan!<br>";
    echo "Email: admin@test.com<br>";
    echo "Password: admin<br>";
} else {
    echo "Error: " . mysqli_error($c);
}
?>