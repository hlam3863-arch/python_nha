<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = isset($_GET['id'])
            ? "SELECT * FROM nha_cung_cap WHERE ma_ncc=" . intval($_GET['id'])
            : "SELECT * FROM nha_cung_cap";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_ncc']);
        $sdt = $conn->real_escape_string($data['sdt']);
        $dc = $conn->real_escape_string($data['dia_chi']);
        $sql = "INSERT INTO nha_cung_cap (ten_ncc, sdt, dia_chi) VALUES ('$ten','$sdt','$dc')";
        echo json_encode(['success' => $conn->query($sql)]);
        break;

    case 'PUT':
        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents("php://input"), true);
        $ten = $conn->real_escape_string($data['ten_ncc']);
        $sdt = $conn->real_escape_string($data['sdt']);
        $dc = $conn->real_escape_string($data['dia_chi']);
        $sql = "UPDATE nha_cung_cap SET ten_ncc='$ten', sdt='$sdt', dia_chi='$dc' WHERE ma_ncc=$id";
        echo json_encode(['success' => $conn->query($sql)]);
        break;

    case 'DELETE':
        $id = intval($_GET['id']);
        echo json_encode(['success' => $conn->query("DELETE FROM nha_cung_cap WHERE ma_ncc=$id")]);
        break;
}
$conn->close();
?>
