<?php
include 'connect.php';
$id = $_GET['id'];
$sql = "SELECT * FROM `the_loai` WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$theloai = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật thể loại</title>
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
        <h1 class="tieu-de">CẬP NHẬT THỂ LOẠI</h1>
    </div>

    <form class="Form" action="index.php?page_layout=capnhattheloai&id=<?php echo $id ?>" method="POST">
        <div class="i-text">
            <p><b>Tên Thể loại</b></p>
            <input type="text" name="tentheloai" value="<?php echo $theloai['ten_the_loai'] ?>" placeholder="Tên thể loại">
        </div>

        <div>
            <button type="submit" name="capnhattk">Cập nhật thể loại</button>
        </div>
    </form>

    <?php
    if (
        isset($_POST['tentheloai']) 
    ) {
        $tenphim = $_POST['tentheloai'];

        if (!empty($tentheloai) ) {
            $sql = "UPDATE `the_loai` 
            SET `ten_the_loai`='$tentheloai'
            WHERE id='$id'";

            $result = mysqli_query($conn, $sql);
            if ($result) {
                echo "<script>window.location.href = 'index.php?page_layout=theloai';</script>";
            }
        } else {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>

</html>