<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = isset($_GET['id'])
            ? "SELECT * FROM vat_tu WHERE ma_vt=" . intval($_GET['id'])
            : "SELECT * FROM vat_tu";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_vt']);
        $dv = $conn->real_escape_string($data['don_vi']);
        $gia = floatval($data['don_gia']);
        $sl = intval($data['so_luong']);
        $sql = "INSERT INTO vat_tu (ten_vt, don_vi, don_gia, so_luong)
                VALUES ('$ten','$dv',$gia,$sl)";
        echo json_encode(['success' => $conn->query($sql)]);
        break;

    case 'PUT':
        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_vt']);
        $dv = $conn->real_escape_string($data['don_vi']);
        $gia = floatval($data['don_gia']);
        $sl = intval($data['so_luong']);
        $sql = "UPDATE vat_tu SET ten_vt='$ten', don_vi='$dv', don_gia=$gia, so_luong=$sl WHERE ma_vt=$id";
        echo json_encode(['success' => $conn->query($sql)]);
        break;

    case 'DELETE':
        $id = intval($_GET['id']);
        echo json_encode(['success' => $conn->query("DELETE FROM vat_tu WHERE ma_vt=$id")]);
        break;
}
$conn->close();
?>
