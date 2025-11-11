<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM khach_hang WHERE ma_kh=$id";
            $result = $conn->query($sql);
            echo json_encode($result->fetch_assoc());
        } else {
            $sql = "SELECT * FROM khach_hang";
            $result = $conn->query($sql);
            $data = [];
            while ($row = $result->fetch_assoc()) $data[] = $row;
            echo json_encode($data);
        }
        break;


    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_kh']);
        $sdt = $conn->real_escape_string($data['sdt']);
        $diachi = $conn->real_escape_string($data['dia_chi']);
        $sql = "INSERT INTO khach_hang (ten_kh, sdt, dia_chi) VALUES ('$ten','$sdt','$diachi')";
        echo json_encode(['success' => $conn->query($sql)]);
        break;


    case 'PUT':
        if (!isset($_GET['id'])) { echo json_encode(['error' => 'Thiếu ID']); break; }
        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_kh']);
        $sdt = $conn->real_escape_string($data['sdt']);
        $diachi = $conn->real_escape_string($data['dia_chi']);
        $sql = "UPDATE khach_hang SET ten_kh='$ten', sdt='$sdt', dia_chi='$diachi' WHERE ma_kh=$id";
        echo json_encode(['success' => $conn->query($sql)]);
        break;


    case 'DELETE':
        if (!isset($_GET['id'])) { echo json_encode(['error' => 'Thiếu ID']); break; }
        $id = intval($_GET['id']);
        $sql = "DELETE FROM khach_hang WHERE ma_kh=$id";
        echo json_encode(['success' => $conn->query($sql)]);
        break;
}
$conn->close();
?>
