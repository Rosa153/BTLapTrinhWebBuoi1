<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kết quả</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 50px;
        }
        fieldset {
            width: 350px;
            margin: auto;
            border: 2px solid blue;
        }
        legend {
            font-weight: bold;
            color: blue;
        }
        label {
            display: inline-block;
            width: 80px;
            text-align: right;
            margin-right: 10px;
        }
        input[readonly] {
            border: none;
            background-color: transparent;
        }
        a {
            color: purple;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <fieldset>
        <legend>PHÉP TÍNH TRÊN HAI SỐ</legend>

        <?php
            if (isset($_POST['so1']) && isset($_POST['so2']) && isset($_POST['pheptinh'])) {
                $so1 = $_POST['so1'];
                $so2 = $_POST['so2'];
                $pheptinh = $_POST['pheptinh'];

                switch ($pheptinh) {
                    case 'cong':
                        $ketqua = $so1 + $so2;
                        $ten = "Cộng";
                        break;
                    case 'tru':
                        $ketqua = $so1 - $so2;
                        $ten = "Trừ";
                        break;
                    case 'nhan':
                        $ketqua = $so1 * $so2;
                        $ten = "Nhân";
                        break;
                    case 'chia':
                        if ($so2 != 0) {
                            $ketqua = $so1 / $so2;
                        } else {
                            $ketqua = "Không thể chia cho 0";
                        }
                        $ten = "Chia";
                        break;
                }
            }
        ?>

        <div style="margin-bottom: 10px;">
            Chọn phép tính: <b><?php echo $ten; ?></b>
        </div>

        <div>
            <label>Số 1:</label>
            <input type="text" value="<?php echo $so1; ?>" readonly>
        </div>
        <div>
            <label>Số 2:</label>
            <input type="text" value="<?php echo $so2; ?>" readonly>
        </div>
        <div>
            <label>Kết quả:</label>
            <input type="text" value="<?php echo $ketqua; ?>" readonly>
        </div>

        <div style="margin-top: 10px;">
            <a href="giaodien.php">Quay lại trang trước</a>
        </div>
    </fieldset>
</body>
</html>
