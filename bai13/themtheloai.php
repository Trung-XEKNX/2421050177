<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        .tieu-de {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            padding: 10px 80px;
            color: black;
            border-radius: 8px;
            background-color: antiquewhite;
            border: 2px solid black;
            font-size: 30px;
            font-weight: bold;
        }

        .Form {
            text-align: center;
            border: 2px solid black;
            border-radius: 10px;
            width: 400px;
            height: auto;
            margin: 10px auto;
            padding: 15px 25px;
            background-color: antiquewhite;
        }

        .Form p {
            margin: 10px 0 5px 0;
            color: #333;
            text-align: left;
        }

        .Form input,
        .Form select {
            width: 100%;
            padding: 7px;
        }

        .Form button {
            margin: 22px 0 5px 0;
            padding: 5px;
            width: 100%;
            border-radius: 15px;
            border: 2px solid black;
            background-color: white;
            color: black;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div style="text-align: center;">
        <h1 class="tieu-de">THÊM THỂ LOẠI</h1>
    </div>

    <form class="Form" action="index.php?page_layout=themtheloai" method="POST">
        <div class="i-text">
            <p><b>Thể loại</b></p>
            <input type="text" name="theloai" id="" placeholder="Thể loại">
        </div>

        <div>
            <button type="submit" name="themtheloai">Thêm thể loại</button>
        </div>
    </form>

    <?php
    include 'connect.php';
    if (
        isset($_POST['theloai'])
    ) {
        $theloai = $_POST['theloai'];

        if (!empty($theloai)) {
            $sql = "INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('$theloai')";

            $result = mysqli_query($conn, $sql);
            if ($result) {
                // echo "<script>window.location.href = 'theloai.php';</script>";
                // exit();
            } else {
                echo "<p style='color: red; text-align: center;'>Lỗi thêm dữ liệu: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
    ?>
</body>

</html>