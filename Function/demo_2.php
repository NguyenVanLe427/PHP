
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm trung bình</title>
</head>
<body>

    <h2>CHƯƠNG TRÌNH TÍNH ĐIỂM TRUNG BÌNH</h2>

    <form action="" method="post">

        <label>Chọn năm học:</label>
        <select name="namhoc">
            <option value="1">Năm 1</option>
            <option value="2">Năm 2</option>
        </select>

        <br><br>

        <label>Điểm kỳ 1:</label>
        <input type="number" name="diem1" step="0.1" required>

        <br><br>

        <label>Điểm kỳ 2:</label>
        <input type="number" name="diem2" step="0.1" required>

        <br><br>

        <button type="submit">Tính điểm</button>

    </form>

    <?php

    // Hàm tính điểm trung bình
    function TinhDiemTB($diem1, $diem2, $namhoc) {

        switch ($namhoc) {
            case 1:
                return ($diem1 + $diem2) / 2;

            case 2:
                return ($diem1 + $diem2) / 3;

            default:
                return 0;
        }
    }

    // Kiểm tra dữ liệu gửi lên
    if (isset($_POST["namhoc"])) {

        $namhoc = $_POST["namhoc"];
        $diem1 = $_POST["diem1"];
        $diem2 = $_POST["diem2"];

        // Gọi hàm tính điểm
        $diemTB = TinhDiemTB($diem1, $diem2, $namhoc);

        echo "<h3>KẾT QUẢ</h3>";
        echo "Năm học: Năm " . $namhoc . "<br>";
        echo "Điểm kỳ 1: " . $diem1 . "<br>";
        echo "Điểm kỳ 2: " . $diem2 . "<br>";
        echo "Điểm trung bình: " . $diemTB;
    }

    ?>

</body>
</html>
