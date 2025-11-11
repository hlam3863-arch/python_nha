<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = isset($_GET['id'])
            ? "SELECT * FROM hoa_don WHERE ma_hd=" . intval($_GET['id'])
            : "SELECT hd.*, kh.ten_kh FROM hoa_don hd LEFT JOIN khach_hang kh ON hd.ma_kh=kh.ma_kh";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $ma_kh = intval($data['ma_kh']);
        $ngay = $conn->real_escape_string($data['ngay_lap']);
        $tong = floatval($data['tong_tien']);
        $sql = "INSERT INTO hoa_don (ma_kh, ngay_lap, tong_tien) VALUES ($ma_kh,'$ngay',$tong)";
        echo json_encode(['success' => $conn->query($sql)]);
        break;
}
$conn->close();
?>
