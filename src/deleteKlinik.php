<?php
include 'index.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if (empty($id)) {
    echo json_encode(["success" => false, "message" => "ID pegawai wajib diisi"]);
    exit;
}

$sql = "DELETE FROM employees WHERE id = $id";

if ($con->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Pegawai berhasil dihapus"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menghapus pegawai", "error" => $con->error]);
}
?>
