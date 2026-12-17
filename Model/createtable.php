<meta charset="UTF-8">
<?php
// 1. Kết nối MySQL
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Hỗ trợ tiếng Việt
mysqli_set_charset($conn, "utf8");

// 2. Tạo database
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS php_db");

// 3. Chọn database
mysqli_select_db($conn, "php_db");

// 4. Xóa bảng cũ (nếu có) rồi tạo bảng mới
mysqli_query($conn, "DROP TABLE IF EXISTS users");

$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100)
) CHARACTER SET utf8";

if (mysqli_query($conn, $sql)) {
    echo "Tạo bảng thành công! <br>";
} else {
    echo "Lỗi tạo bảng: " . mysqli_error($conn) . "<br>";
}

// 5. Thêm dữ liệu
$sql = "INSERT INTO users (id, first_name, last_name, email) VALUES
(1, 'Peter', 'Parker', 'peterparker@mail.com'),
(2, 'John', 'Rambo', 'johnrambo@mail.com'),
(3, 'Clark', 'Kent', 'clarkkent@mail.com'),
(4, 'John', 'Carter', 'johncarter@mail.com'),
(5, 'Harry', 'Potter', 'harrypotter@mail.com'),
(6, 'vo cong', 'dinh', 'dinhvcvn@gmail.com'),
(7, 'Minh Tram', 'Nguyen', 'minhtramvn@gmail.com'),
(8, 'Hermione', 'Granger', 'hermionegranger@mail.com'),
(9, 'Ron', 'Weasley', 'ronweasley@mail.com'),
(15, 'Thanh Van', 'Nguyễn', 'dinhvcvn111@gmail.com'),
(16, 'Thanh Van', 'Nguyễn', 'dinhvcvn111111@gmail.com')";

if (mysqli_query($conn, $sql)) {
    echo "Thêm dữ liệu thành công!";
} else {
    echo "Lỗi thêm dữ liệu: " . mysqli_error($conn);
}

// 6. Đóng kết nối
mysqli_close($conn);
?>