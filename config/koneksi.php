<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "parkir_mall";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("DATABASE ERROR: " . mysqli_connect_error());
}

?>
