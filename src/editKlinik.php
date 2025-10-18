<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'index.php';
header('Content-Type: application/json');

// Ambil data JSON dari Flutter
$data = json_decode(file_get_contents("php://input"), true);

// Ambil data dari JSON
$id = $data['id'] ?? '';
$name = $data['name'] ?? '';
$role = $data['role'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$department = $data['department'] ?? '';

// Validasi
if (empty($id) || empty($name) || empty($role) || empty($phone) || empty($email) || empty($department)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Escape string untuk keamanan
$id = mysqli_real_escape_string($con, $id);
$name = mysqli_real_escape_string($con, $name);
$role = mysqli_real_escape_string($con, $role);
$phone = mysqli_real_escape_string($con, $phone);
$email = mysqli_real_escape_string($con, $email);
$department = mysqli_real_escape_string($con, $department);

// Query update
// Jika id di DB tipe int, hapus tanda kutip di '$id'
$sql = "UPDATE employees SET 
            name='$name',
            role='$role',
            phone='$phone',
            email='$email',
            department='$department',
            updated_at=NOW()
        WHERE id='$id'";

if ($con->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Data pegawai berhasil diupdate"]);
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Gagal mengupdate data", 
        "error" => $con->error,
        "query" => $sql
    ]);
}
?>
