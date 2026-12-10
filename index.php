<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">

    <h1>Thanh Toán</h1>

    <form action = "Xu_ly.php" method = "post" >
        <div class="form-group">
        <p>Số tiền: </p>
        <input type = "number" name = "sodu">
        <p>Chọn phuong thức thanh toán:</p>

        <select name = "method">
            <option value = "VS" name = "VS">ViSaPayment</option>
            <option value = "MM" name = "MM">MOMOPayment</option>
            <option value = "PP" name = "PP">PaypalPatment</option>
        </select>
        <br></br>

        <button type = "submit">Submit</button>
        </div>
    </form>
    </div>
</body>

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
    
        
   
        
    
</style>
</html>