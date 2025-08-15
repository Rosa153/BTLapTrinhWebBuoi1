<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHÉP TÍNH TRÊN HAI SỐ</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 50px;
        }
        fieldset {
            width: 400px;
            margin: auto;
            border: 2px solid #568F87;
        }
        legend {
            font-weight: bold;
            color: #568F87;
        }
        label {
            display: inline-block;
            width: 100px;
            text-align: right;
            margin-right: 10px;
        }
        input[type="number"] {
            width: 150px;
        }
        .btn {
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <form action="ketqua.php" method="post">
        <fieldset>
            <legend>PHÉP TÍNH TRÊN HAI SỐ</legend>

            <div style="margin-bottom: 10px; color: #0F828C;">
                Chọn phép tính:
                <input type="radio" name="pheptinh" value="cong" required> Cộng
                <input type="radio" name="pheptinh" value="tru"> Trừ
                <input type="radio" name="pheptinh" value="nhan"> Nhân
                <input type="radio" name="pheptinh" value="chia"> Chia
            </div>

            <div>
                <label>Số thứ nhất:</label>
                <input type="number" name="so1" required>
            </div>

            <div style="margin-top: 10px;">
                <label>Số thứ hai:</label>
                <input type="number" name="so2" required>
            </div>

            <div style="margin-top: 15px;">
                <input type="submit" value="Tính" class="btn">
            </div>
        </fieldset>
    </form>
</body>
</html>
