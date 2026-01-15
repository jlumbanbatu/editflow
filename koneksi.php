<?php
$host = "localhost";
$user = "editflow_db";
$pass = "Junikagi2104";
$db   = "editflow_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>