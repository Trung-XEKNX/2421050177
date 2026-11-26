<?php
include 'connect.php';
$id = $_GET['id'];

$sql = "SELECT * FROM `phim` WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$phim = mysqli_fetch_assoc($result);

$sql_phim_tl = "SELECT the_loai_id FROM `phim_the_loai` WHERE phim_id = '$id'";
$result_phim_tl = mysqli_query($conn, $sql_phim_tl);
$phim_tl = mysqli_fetch_assoc($result_phim_tl);
$current_theloai_id = $phim_tl ? $phim_tl['the_loai_id'] : '';

$sql_tl = "SELECT * FROM `the_loai`";
$result_tl = mysqli_query($conn, $sql_tl);

$sql_dd = "SELECT * FROM `dao_dien`";
$result_dd = mysqli_query($conn, $sql_dd);

?>
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật phim</title>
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
        <h1 class="tieu-de">CẬP NHẬT PHIM</h1>
    </div>

    <form class="Form" action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST">
        <div class="i-text">
            <p><b>Tên Phim</b></p>
            <input type="text" name="tenphim" value="<?php echo $phim['ten_phim'] ?>" placeholder="Tên phim">
        </div>

        <div class="i-text">
            <p><b>Quốc Gia</b></p>
            <input type="text" name="quocgia" value="<?php echo $phim['quoc_gia'] ?>" placeholder="Quốc Gia">
        </div>

        <div class="i-text">
            <p><b>Đạo Diễn</b></p>
            <select name="daodien">
                <option value="">Chọn đạo diễn</option>
                <?php
                while ($dd = mysqli_fetch_assoc($result_dd)) {
                    $selected = ($dd['id'] == $phim['dao_dien_id']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $dd['id'] ?>" <?php echo $selected ?>>
                        <?php echo $dd['ho_ten'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <p><b>Thể loại</b></p>
            <select name="theloai">
                <option value="">Chọn thể loại</option>
                <?php
                while ($tl = mysqli_fetch_assoc($result_tl)) {
                    $selected = ($tl['id'] == $current_theloai_id) ? 'selected' : '';
                ?>
                    <option value="<?php echo $tl['id'] ?>" <?php echo $selected ?>>
                        <?php echo $tl['ten_the_loai'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <p><b>Ngày ra mắt</b></p>
            <input type="date" name="nam" value="<?php echo $phim['nam'] ?>" placeholder="Ngày ra mắt">
        </div>

        <div class="i-text">
            <p><b>Độ tuổi</b></p>
            <input type="number" name="dotuoi" value="<?php echo $phim['do_tuoi'] ?>" placeholder="Độ tuổi">
        </div>

        <div>
            <button type="submit" name="capnhattk">Cập nhật tài khoản</button>
        </div>
    </form>

    <?php
    if (
        isset($_POST['tenphim']) &&
        isset($_POST['quocgia']) &&
        isset($_POST['daodien']) &&
        isset($_POST['theloai']) &&
        isset($_POST['nam']) &&
        isset($_POST['dotuoi'])
    ) {
        $tenphim = $_POST['tenphim'];
        $quocgia = $_POST['quocgia'];
        $daodien = $_POST['daodien'];
        $theloai = $_POST['theloai'];
        $nam = $_POST['nam'];
        $dotuoi = $_POST['dotuoi'];

        if (!empty($tenphim) && !empty($quocgia) && !empty($daodien) && !empty($theloai) && !empty($nam) && !empty($dotuoi)) {
            $sql_update = "UPDATE `phim` 
                           SET `ten_phim` = '$tenphim',
                               `quoc_gia` = '$quocgia',
                               `dao_dien_id` = '$daodien',
                               `nam` = '$nam',
                               `do_tuoi` = '$dotuoi'
                           WHERE id = '$id'";
            $result_update = mysqli_query($conn, $sql_update);
            if ($phim_tl) {
                $sql_update_tl = "UPDATE `phim_the_loai` SET `the_loai_id` = '$theloai' WHERE `phim_id` = '$id'";
            } else {
                $sql_update_tl = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$id', '$theloai')";
            }
            $result_update_tl = mysqli_query($conn, $sql_update_tl);

            if ($result_update && $result_update_tl) {
                echo "<script>window.location.href = 'index.php?page_layout=phim';</script>";
            } else {
                echo "<p style='color: red; text-align: center;'>Lỗi SQL: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>

</html>