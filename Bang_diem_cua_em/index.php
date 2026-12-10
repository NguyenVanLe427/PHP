
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm của em</title>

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
        }

        select {
            padding: 10px;
            font-size: 18px;
            border-radius: 6px;
        }

        .buttons {
            text-align: center;
            margin-top: 30px;
        }

        button {
            padding: 12px 35px;
            margin: 0 15px;
            border: none;
            border-radius: 7px;
            font-size: 17px;
            cursor: pointer;
        }

        .ok {
            background-color: #2874a6;
            color: white;
        }

        .cancel {
            background-color: #ddd;
            color: #333;
        }

        .ok:hover {
            background-color: #1a5276;
        }

        .cancel:hover {
            background-color: #bbb;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>BẢNG ĐIỂM CỦA EM</h1>

    <form action="xu_ly.php" method="post">

        <div class="form-group">
            <label>Semester 1:</label>
            <input type="number" name="diem1"
                   min="0" max="10" step="0.1" required>
        </div>

        <div class="form-group">
            <label>Semester 2:</label>
            <input type="number" name="diem2"
                   min="0" max="10" step="0.1" required>
        </div>

        <div class="form-group">
            <label>Year:</label>

            <select name="namhoc">
                <option value="1">Năm 1</option>
                <option value="2">Năm 2</option>
            </select>
        </div>

        <div class="form-group">
            <label>Summarise:</label>
            <input type="text" value="" placeholder="Chưa có kết quả" readonly>
        </div>

        <div class="buttons">
            <button type="submit" class="ok">OK</button>
            <button type="reset" class="cancel">Cancel</button>
        </div>

    </form>

</div>

</body>
</html>
