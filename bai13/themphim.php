<?php
include 'connect.php';
$sql_tl = "SELECT * FROM `the_loai`";
$result_tl = mysqli_query($conn, $sql_tl);

$sql_dd = "SELECT * FROM `dao_dien`";
$result_dd = mysqli_query($conn, $sql_dd);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm phim</title>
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
        <h1 class="tieu-de">THÊM PHIM</h1>
    </div>

    <form class="Form" action="index.php?page_layout=themphim" method="POST">
        <div class="i-text">
            <p><b>Tên Phim</b></p>
            <input type="text" name="tenphim" id="" placeholder="Tên phim">
        </div>

        <div class="i-text">
            <p><b>Quốc Gia</b></p>
            <input type="text" name="quocgia" id="" placeholder="Quốc Gia">
        </div>

        <div class="i-text">
            <p><b>Đạo Diễn</b></p>
            <select name="daoDien" id="">
                <option value="">Chọn đạo diễn</option>
                <?php
                while ($dd = mysqli_fetch_array($result_dd)) {
                ?>
                    <option value="<?php echo $dd['id'] ?>">
                        <?php echo $dd['ho_ten'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <p><b>Thể loại</b></p>
            <select name="theloai" id="">
                <option value="">Chọn thể loại</option>
                <?php
                while ($tl = mysqli_fetch_array($result_tl)) {
                ?>
                    <option value="<?php echo $tl['id'] ?>">
                        <?php echo $tl['ten_the_loai'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <p><b>Ngày ra mắt</b></p>
            <input type="date" name="nam" id="" placeholder="Ngày ra mắt">
        </div>

        <div class="i-text">
            <p><b>Độ tuổi</b></p>
            <input type="number" name="dotuoi" id="" placeholder="Độ tuổi">
        </div>

        <div class="i-text">
            <p><b>Mô tả</b></p>
            <input type="text" name="mota" id="" placeholder="Mô tả">
        </div>

        <div>
            <button type="submit" name="themphim">Thêm phim</button>
        </div>
    </form>

    <?php
    if (
        isset($_POST['tenphim']) &&
        isset($_POST['quocgia']) &&
        isset($_POST['daoDien']) &&
        isset($_POST['theloai']) &&
        isset($_POST['nam']) &&
        isset($_POST['dotuoi']) &&
        isset($_POST['mota'])
    ) {
        $tenphim = $_POST['tenphim'];
        $quocgia = $_POST['quocgia'];
        $iddaodien = $_POST['daoDien'];
        $the_loai = $_POST['theloai'];
        $nam = $_POST['nam'];
        $dotuoi = $_POST['dotuoi'];
        $mota = $_POST['mota'];

        if (!empty($tenphim) && !empty($quocgia) && !empty($iddaodien) && !empty($the_loai) && !empty($nam) && !empty($dotuoi) && !empty($mota)) {
            $sql = "INSERT INTO `phim`(`ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`) 
                    VALUES ('$tenphim','$quocgia','$iddaodien','$nam','$dotuoi','$mota')";

            $result = mysqli_query($conn, $sql);
            if ($result) {
                $phim_id = mysqli_insert_id($conn);
                $sql_tl = "INSERT INTO `phim_the_loai`(`phim_id`, `the_loai_id`) 
                           VALUES ('$phim_id', '$the_loai')";
                mysqli_query($conn, $sql_tl);

            $result = mysqli_query($conn, $sql);
            if ($result) {
                // header("location:index.php?page_layout=taikhoan");
            }
        } else {
            echo "<p style='color: red'> vui lòng nhập đầy đủ thông tin </p>";
        }
        }}
    ?>
</body>

</html> 