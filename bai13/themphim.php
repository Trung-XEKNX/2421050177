<?php
include_once 'connect.php';
$sql_tl = "SELECT * FROM `the_loai`";
$result_tl = mysqli_query($conn, $sql_tl);

$sql_dd = "SELECT * FROM `dao_dien`";
$result_dd = mysqli_query($conn, $sql_dd);
?>
<!DOCTYPE html>
<html lang="en">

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


<body>
    <div style="text-align: center;">
        <h1 class="tieu-de">THÊM PHIM</h1>
    </div>

    <form class="Form" action="index.php?page_layout=themphim" method="POST" enctype="multipart/form-data">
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
            <select name="daoDien">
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
            <select name="theloai">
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


        <div class="i-text">
            <p><b>Trailer</b></p>
            <input type="text" name="trailer" id="" placeholder="Trailer">
        </div>
        <div class="i-text">
            <input type="file" name="fileToUpLoad" accept="image/*">
        </div>
        <div>
            <button type="submit" name="submit">Thêm phim</button>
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
        isset($_POST['mota']) &&
        isset($_POST['trailer']) &&
        isset($_FILES['fileToUpLoad'])
    ) {
        $tenphim   = $_POST['tenphim'];
        $quocgia   = $_POST['quocgia'];
        $iddaodien = $_POST['daoDien'];
        $the_loai  = $_POST['theloai'];
        $nam       = $_POST['nam'];
        $dotuoi    = $_POST['dotuoi'];
        $mota      = $_POST['mota'];
        $trailer   = $_POST['trailer'];

        if (
            !empty($tenphim) &&
            !empty($quocgia) &&
            !empty($iddaodien) &&
            !empty($the_loai) &&
            !empty($nam) &&
            !empty($dotuoi) &&
            !empty($mota) &&
            !empty($trailer) &&
            !empty($_FILES["fileToUpLoad"]["name"])
        ) {
            //xử lí ảnh
            $target_dir = "upload/";
            $target_file = $target_dir . basename($_FILES["fileToUpLoad"]["name"]);

            $uploadOK = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            //kiểm tra xem file ảnh có hợp lệ hay k
            if (isset($_POST["submit"])) {
                $check = getimagesize($_FILES["fileToUpLoad"]["tmp_name"]);
                if ($check !== false) {
                    $uploadOK = 1;
                } else {
                    echo "file không phải là ảnh.";
                    $uploadOK = 0;
                }
            }

            //kiểm tra nếu file đã tồn tại
            if (file_exists($target_file)) {
                echo "File này đã tồn tại trên hệ thống";
                $uploadOk = 2;
            }

            //kiểm tra kích thước file
            if ($_FILES["fileToUpLoad"]["size"] > 1000000) {
                echo "File quá lớn";
                $uploadOK = 0;
            }

            //cho phép các định dạng file ảnh nhất định
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                echo "chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                $uploadOK = 0;
            }

            //kết thúc xử lí hình ảnh
            if ($uploadOK == 0) {
                echo "<p style='color: red; text-align: center;'>File của bạn chưa được tải lên.</p>";
            } else {
                if (move_uploaded_file($_FILES["fileToUpLoad"]["tmp_name"], $target_file)) {
                    $sql = "INSERT INTO `phim`(`ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`, `trailer`, `poster_url`) 
                        VALUES ('$tenphim', '$quocgia', '$iddaodien', '$nam', '$dotuoi', '$mota', '$trailer', '$target_file')";

                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        $phim_id = mysqli_insert_id($conn);
                        $sql_tl = "INSERT INTO `phim_the_loai`(`phim_id`, `the_loai_id`) 
                               VALUES ('$phim_id', '$the_loai')";
                        mysqli_query($conn, $sql_tl);

                        header("Location: index.php?page_layout=phim");
                        exit();
                    } else {
                        echo "<p style='color: red; text-align: center;'>Lỗi SQL: " . mysqli_error($conn) . "</p>";
                    }
                }
            }
        } else {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin và chọn ảnh poster.</p>";
        }
    }
    ?>