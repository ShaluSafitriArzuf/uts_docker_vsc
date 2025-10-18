<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'index.php';
header('Content-Type: application/json');

// Ambil data JSON dari request
$data = json_decode(file_get_contents("php://input"), true);

// Ambil data dari JSON
$name = $data['name'] ?? '';
$role = $data['role'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$department = $data['department'] ?? '';

// Validasi sederhana
if (empty($name) || empty($role) || empty($phone) || empty($email) || empty($department)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Query insert ke tabel pegawai
$sql = "INSERT INTO employees (name, role, phone, email, department, created_at, updated_at)
        VALUES ('$name', '$role', '$phone', '$email', '$department', NOW(), NOW())";

// Eksekusi query
if ($con->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Pegawai berhasil ditambahkan"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menambah pegawai", "error" => $con->error]);
}
?>
