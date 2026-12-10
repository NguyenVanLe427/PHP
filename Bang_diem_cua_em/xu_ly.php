
<?php
if (isset($_POST["diem1"]) && isset($_POST["diem2"]) && isset($_POST["namhoc"])) {
    $diem1 = $_POST["diem1"];
    $diem2 = $_POST["diem2"];
    $namhoc = $_POST["namhoc"];
    // Validate dữ liệu
    if (!is_numeric($diem1) || !is_numeric($diem2)) {
        echo "Điểm phải là số!";
        exit;
    }
    if ($diem1 < 0 || $diem1 > 10 || $diem2 < 0 || $diem2 > 10) {
        echo "Điểm phải từ 0 đến 10!";
        exit;
    }   
    if ($namhoc != 1 && $namhoc != 2) {
        echo "Năm học không hợp lệ!";
        exit;
    }
    // Hàm tính điểm trung bình
    function TinhDiemTB($diem1, $diem2, $namhoc) {

        switch ($namhoc) {
            case 1:
                return ($diem1 + $diem2) / 2;

            case 2:
                return ($diem1 + $diem2 * 2) / 3;
        }
    }
    $diemTB = TinhDiemTB($diem1, $diem2, $namhoc);

    // Xếp loại học sinh
    if ($diemTB > 9) {
        $xeploai = "HỌC SINH XUẤT SẮC";
        $mau = "green";
    }
    elseif ($diemTB > 8) {
        $xeploai = "HỌC SINH GIỎI";
        $mau = "blue";
    }
    elseif ($diemTB > 7) {
        $xeploai = "HỌC SINH KHÁ";
        $mau = "#2874a6";
    }
    elseif ($diemTB > 5) {
        $xeploai = "HỌC SINH TRUNG BÌNH";
        $mau = "#d68910";
    }
    else {
        $xeploai = "HỌC SINH YẾU";
        $mau = "red";
    }

}
else {
    echo "Vui lòng nhập đầy đủ dữ liệu!";
    exit;
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả bảng điểm</title>

    <style>
        body {
            font-family: Arial;
            background-color: #eaf2f8;
        }

        .container {
            width: 750px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px #ccc;
        }

        h1 {
            text-align: center;
            color: #2874a6;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 22px;
        }

        label {
            width: 170px;
            font-size: 19px;
            color: #333;
        }

        input {
            flex: 1;
            padding: 12px;
            font-size: 18px;
            border: 1px solid #bbb;
            border-radius: 6px;
            background-color: #f4f6f7;
        }

        .xeploai {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            margin-top: 35px;
            color: <?php echo $mau; ?>;
        }

        .buttons {
            text-align: center;
            margin-top: 35px;
        }

        button {
            padding: 12px 35px;
            border: none;
            border-radius: 7px;
            font-size: 17px;
            background-color: #2874a6;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #1a5276;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>BẢNG ĐIỂM CỦA EM</h1>

    <div class="form-group">
        <label>Semester 1:</label>
        <input type="text" value="<?php echo $diem1; ?>" readonly>
    </div>

    <div class="form-group">
        <label>Semester 2:</label>
        <input type="text" value="<?php echo $diem2; ?>" readonly>
    </div>

    <div class="form-group">
        <label>Year:</label>
        <input type="text" value="<?php echo $namhoc; ?>" readonly>
    </div>

    <div class="form-group">
        <label>Summarise:</label>
        <input type="text" value="<?php echo round($diemTB, 2); ?>" readonly>
    </div>

    <div class="xeploai">
        <?php echo $xeploai; ?>
    </div>

    <div class="buttons">
        <a href="index.php">
            <button type="button">Quay lại</button>
        </a>
    </div>

</div>

</body>
</html>
