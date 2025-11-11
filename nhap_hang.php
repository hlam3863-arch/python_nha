<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT nh.*, ncc.ten_ncc, vt.ten_vt 
                FROM nhap_hang nh
                JOIN nha_cung_cap ncc ON nh.ma_ncc=ncc.ma_ncc
                JOIN vat_tu vt ON nh.ma_vt=vt.ma_vt";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;
}
$conn->close();
?>
