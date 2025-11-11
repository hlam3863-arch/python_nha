<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT cthd.*, vt.ten_vt 
                FROM chi_tiet_hoa_don cthd 
                JOIN vat_tu vt ON cthd.ma_vt = vt.ma_vt";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;
}
$conn->close();
?>
