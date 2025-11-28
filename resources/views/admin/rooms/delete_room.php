<?php
// delete_room.php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "qlks";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Kết nối thất bại: ' . $conn->connect_error]));
}

// Lấy ID phòng cần xóa
$roomId = $_POST['id'];

// Thực hiện xóa
$sql = "DELETE FROM phong WHERE MaPhong = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roomId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Xóa phòng thành công']);
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa phòng: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>