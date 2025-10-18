<?php
error_reporting(0);
ini_set('display_errors', 0);

include 'index.php';
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT * FROM employees ORDER BY id DESC";
$result = $con->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode([
    "success" => true,
    "message" => "Data pegawai berhasil diambil",
    "data" => $data
]);
?>
