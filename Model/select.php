<meta charset="UTF-8">
<?php
// 1. Kết nối và chọn database
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
mysqli_select_db($conn, "php_db");

// 2. Lấy dữ liệu
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

// 3. Vẽ bảng HTML
echo "<table border='1' width='100%'>";

echo "<tr>";
echo "<th>id</th>";
echo "<th>first_name</th>";
echo "<th>last_name</th>";
echo "<th>email</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["first_name"] . "</td>";
    echo "<td>" . $row["last_name"] . "</td>";
    echo "<td>" . $row["email"] . "</td>";
    echo "</tr>";
}

echo "</table>";

// 4. Đóng kết nối
mysqli_close($conn);
?>