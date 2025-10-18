<?php
$host = "db";                  // sesuai docker-compose (service name = db)
$db   = "uts_microservices_shalu"; // nama database UTS kamu
$user = "userku";              // username dari docker-compose
$pass = "passku";              // password dari docker-compose

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
?>
