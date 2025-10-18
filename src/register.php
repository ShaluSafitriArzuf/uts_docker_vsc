<?php
header("Access-Control-Allow-Origin: *"); // bisa diganti dengan domain Flutter Web jika perlu
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'index.php';
header('Content-Type: application/json');

// Ambil data dari POST
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert data ke database
$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashedPassword')";

if ($con->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Register berhasil"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal register: " . $con->error]);
}

$con->close();
?>
