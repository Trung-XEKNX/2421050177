<?php
include_once 'connect.php';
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

if (
    isset($_POST['tenPhim']) &&
    isset($_POST['quocGia']) &&
    isset($_POST['daoDien']) &&
    isset($_POST['theLoai']) &&
    isset($_POST['nam']) &&
    isset($_POST['doTuoi']) &&
    isset($_POST['moTa']) &&
    isset($_POST['trailer'])
) {
    $tenPhim = $_POST['tenPhim'];
    $quocGia = $_POST['quocGia'];
    $daoDien = $_POST['daoDien'];
    $theLoai = $_POST['theLoai'];
    $nam     = $_POST['nam'];
    $doTuoi  = $_POST['doTuoi'];
    $moTa    = $_POST['moTa'];
    $trailer = $_POST['trailer'];

    if (
        !empty($tenPhim) &&
        !empty($quocGia) &&
        !empty($daoDien) &&
        !empty($theLoai) &&
        !empty($nam) &&
        !empty($doTuoi) &&
        !empty($moTa) &&
        !empty($trailer)
    ) {
        // Giữ nguyên ảnh poster cũ nếu người dùng không chọn ảnh mới
        $poster_url = $phim['poster_url'];
        $uploadOk = 1;

        // Nếu người dùng có chọn ảnh mới thì xử lý upload
        if (!empty($_FILES["fileToUpload"]["name"])) {
            $target_dir = "upload/";
            $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                echo "<p style='color: red; text-align: center;'>File không phải là ảnh.</p>";
                $uploadOk = 0;
            }

            if ($_FILES["fileToUpload"]["size"] > 1000000) {
                echo "<p style='color: red; text-align: center;'>File quá lớn.</p>";
                $uploadOk = 0;
            }

            if (
                $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif"
            ) {
                echo "<p style='color: red; text-align: center;'>Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.</p>";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    $poster_url = $target_file;
                } else {
                    $uploadOk = 0;
                    echo "<p style='color: red; text-align: center;'>Tải ảnh thất bại.</p>";
                }
            }
        }

        if ($uploadOk == 1) {
            $sql_update = "UPDATE `phim` 
                           SET `ten_phim` = '$tenPhim',
                               `quoc_gia` = '$quocGia',
                               `dao_dien_id` = '$daoDien',
                               `nam` = '$nam',
                               `do_tuoi` = '$doTuoi',
                               `mo_ta` = '$moTa',
                               `trailer` = '$trailer',
                               `poster_url` = '$poster_url'
                           WHERE id = '$id'";
            $result_update = mysqli_query($conn, $sql_update);

            if ($phim_tl) {
                $sql_update_tl = "UPDATE `phim_the_loai` SET `the_loai_id` = '$theLoai' WHERE `phim_id` = '$id'";
            } else {
                $sql_update_tl = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$id', '$theLoai')";
            }
            $result_update_tl = mysqli_query($conn, $sql_update_tl);

            if ($result_update && $result_update_tl) {
                header("Location: index.php?page_layout=phim");
                exit();
            } else {
                echo "<p style='color: red; text-align: center;'>Lỗi SQL: " . mysqli_error($conn) . "</p>";
            }
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

?>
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
        <h1 class="tieu-de">CẬP NHẬT PHIM</h1>
    </div>

    <form class="Form" action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div class="i-text">
            <p><b>Tên Phim</b></p>
            <input type="text" name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" placeholder="Tên phim">
        </div>

        <div class="i-text">
            <p><b>Quốc Gia</b></p>
            <input type="text" name="quocGia" value="<?php echo $phim['quoc_gia'] ?>" placeholder="Quốc Gia">
        </div>

        <div class="i-text">
            <p><b>Đạo Diễn</b></p>
            <select name="daoDien">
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
            <select name="theLoai">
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
            <input type="date" name="nam" value="<?php echo date('Y-m-d', strtotime($phim['nam'])) ?>">
        </div>

        <div class="i-text">
            <p><b>Độ tuổi</b></p>
            <input type="number" name="doTuoi" value="<?php echo $phim['do_tuoi'] ?>" placeholder="Độ tuổi">
        </div>

        <div class="i-text">
            <p><b>Mô tả</b></p>
            <input type="text" name="moTa" value="<?php echo $phim['mo_ta'] ?>" placeholder="Mô tả">
        </div>

        <div class="i-text">
            <p><b>Trailer</b></p>
            <input type="text" name="trailer" value="<?php echo $phim['trailer'] ?>" placeholder="Trailer">
        </div>

        <div class="i-text">
            <p><b>Poster hiện tại</b></p>
            <?php if (!empty($phim['poster_url'])) { ?>
                <img src="<?php echo $phim['poster_url'] ?>" alt="Poster" width="100" style="display: block; margin-bottom: 8px;">
            <?php } ?>
            <input type="file" name="fileToUpload">
        </div>

        <div>
            <button type="submit" name="submit">Cập nhật phim</button>
        </div>
    </form>
</body>

</html>