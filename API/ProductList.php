<?php
header('Content-Type: application/json');

// Sửa lại tên database cho đúng với cấu hình MySQL của bạn
$servername = "localhost";
$username = "root";
$password = ""; // sửa lại nếu có mật khẩu
$dbname = "quanlysieuthi"; // Đảm bảo database này đã tồn tại

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

// Truy vấn danh sách sản phẩm
$sql = "SELECT MaSP, TenSP, Gia, HinhAnh, MoTa, MaDM FROM sanpham";
$result = $conn->query($sql);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();

echo json_encode(['status' => 'success', 'products' => $products]);
