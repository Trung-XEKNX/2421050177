<!-- Hướng đi : connect.php -> dangnhap.php -> index.php -> trangchu.php -->

với connect.php (Kết nối cơ sở dữ liệu)
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netflix";

// Khởi tạo kết nối
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Thiết lập bảng mã UTF-8
mysqli_set_charset($conn, "utf8mb4");

// echo "Connected successfully";
?>


với index.php ( thanh header + điều hướng)
<?php
ob_start(); //Khởi động bộ đệm đầu ra -sử dụng ở dòng đầu tiên để chống lỗi chuyển hướng header())
session_start(); //Khởi động hoặc tiếp tục một phiên làm việc
if (!isset($_SESSION['dangnhap'])) {  //Nếu chưa tồn tại trạng thái đăng nhập thì thực hiện các lệnh bên trong.
    header("Location: dangnhap.php"); //Chuyển hướng
    exit(); //Dừng toàn bộ quá trình thực thi PHP hiện tại.
}
//tóm tắt: khởi động rồi dùng if check xem đăng nhập hay chưa, 
//chưa thì chuyển hướng về đăng nhập bắt đn và không chạy tiếp các code ở dưới
include 'connect.php'; //kết nối với connect ( database)
?>
<!DOCTYPE html>
<codehtml>
    <?php
    if (isset($_GET['page_layout'])) { //Kiểm tra URL có tham số page_layout hay không 
        $page  = $_GET['page_layout']; // gán giá trị thso vào $page
        switch ($page) {
            case 'trangchu':
                include 'trangchu.php';
                break;
            case 'taikhoan':
                include 'taikhoan.php';
                break;
            case 'danhmuc':
                include 'theloai.php';
                break;
            case 'phim':
                include 'phim.php';
                break;
        }
    } else { // sau đăng nhập sẽ được nhảy ra trang chủ
        include 'trangchu.php';
    }
    ?>
</codehtml>

//với dangnhap.php
<?php
session_start();  //khởi tạo ss
include 'connect.php'; //kn database
/** @var mysqli $conn */ //cho vscode bt $conn là biến kết nối MySQL

$error = ""; //tạo biến chuỗi rỗng 
//$_POST[]: Truy xuất dữ liệu từ Form.
if (isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {
    //Chỉ thực hiện quá trình xử lý đăng nhập khi cả hai trường tên đăng nhập và mật khẩu được gửi lên từ Form.
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$tenDangNhap' AND mat_khau = '$matKhau'";
    //mysqli_query(): Hàm thực thi câu lệnh SQL.
    $result = mysqli_query($conn, $sql);
    //Gửi câu truy vấn $sql thông qua kết nối $conn đến Database và nhận kết quả trả về để xử lý.

    if (mysqli_num_rows($result) > 0) {
        //mysqli_num_rows(): Hàm trả về số lượng dòng dữ liệu trong kết quả truy vấn.
        $_SESSION['dangnhap'] = "thanhcong"; //tạo và lưu trạng thái đã đăng nhập thành công
        header("Location: index.php");
        //header(): Hàm gửi thông tin HTTP Header từ máy chủ đến trình duyệt.
        //Yêu cầu trình duyệt chuyển người dùng đến trang index.php sau khi đăng nhập thành công
        exit(); //k chạy các lệnh dưới nữa
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không chính xác";
    }
}
?>
<codehtml></codehtml>

với phim.php
<?php
include_once 'connect.php';

$sql = "SELECT phim.*, --Lấy tất cả các cột trong bảng phim
            dao_dien.ho_ten AS ten_dao_dien, --Lấy cột ho_ten từ bảng dao_dien
            the_loai.ten_the_loai AS the_loai  --Lấy cột ten_the_loai từ bảng the_loai
            FROM phim  --Lấy bảng phim làm bảng gốc để kết hợp với các bảng dữ liệu khác
            LEFT JOIN dao_dien ON phim.dao_dien_id = dao_dien.id  --Kết hợp b phim với b đạo diễn qua ID đạo diễn để lấy tên đạo diễn
            LEFT JOIN phim_the_loai ON phim.id = phim_the_loai.phim_id --Kết hợp b phim với b trung gian để xác định phim thuộc những thể loại nào
            LEFT JOIN the_loai ON phim_the_loai.the_loai_id = the_loai.id --Dựa vào ID thể loại trong bảng trung gian để lấy tên thể loại tương ứng
            ORDER BY phim.id DESC"; //Sắp xếp danh sách phim theo ID từ lớn đến nhỏ
$result = mysqli_query($conn, $sql); //Gửi câu truy vấn SQL đến Database thông qua kết nối $conn và lưu tập kết quả trả về vào biến $result
?>
<codehtml>
    <?php
    while ($row = mysqli_fetch_array($result)) {
    ?>
        <tr>
            <td><?php echo $row['id'] ?></td> <!-- hiển thị hàng  -->
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['quoc_gia'] ?></td>
            <td><?php echo $row['ten_dao_dien'] ?></td>
            <td><?php echo $row['the_loai'] ?></td>
            <td><?php echo $row['nam'] ?></td>
            <td><?php echo $row['do_tuoi'] ?></td>
            <td><?php echo $row['mo_ta'] ?></td>
            <td><?php echo $row['trailer'] ?></td>
            <td>
                <img src="<?php echo $row['poster_url'] ?>" alt="Poster" width="80">
            </td>
            <td>
                <a class="cap-nhat" href="index.php?page_layout=capnhatphim&id=<?php echo $row['id'] ?>">cập nhật</a>
                <a class="xoa" href="index.php?page_layout=xoaphim&id=<?php echo $row['id'] ?>">xóa</a>
            </td>
        </tr>
    <?php
    }
    ?>
</codehtml>

Với capnhatphim.php
<?php
include_once 'connect.php';
$id = $_GET['id']; //lấy ID phim từ URL để xác định bản ghi cần cập nhật

$sql = "SELECT * FROM `phim` WHERE id = '$id'"; //đặt biết sql = toàn bộ id từ bảng phim
$result = mysqli_query($conn, $sql);
$phim = mysqli_fetch_assoc($result);
//Truy vấn bảng phim theo ID và lưu toàn bộ thông tin của bộ phim đó vào biến $phim để sử dụng trong form cập nhật.

$sql_phim_tl = "SELECT the_loai_id FROM `phim_the_loai` WHERE phim_id = '$id'"; //Truy vấn ID thể loại được liên kết với phim đang chọn
$result_phim_tl = mysqli_query($conn, $sql_phim_tl);
$phim_tl = mysqli_fetch_assoc($result_phim_tl);
$current_theloai_id = $phim_tl ? $phim_tl['the_loai_id'] : ''; //Kiểm tra kết quả truy vấn thể loại. Nếu tìm thấy dữ liệu thì lấy ID thể loại lưu vào $current_theloai_id; nếu không tìm thấy thì gán chuỗi rỗng.

$sql_tl = "SELECT * FROM `the_loai`"; //Lấy toàn bộ dữ liệu trong bảng the_loai
$result_tl = mysqli_query($conn, $sql_tl); //lưu kết quả vào $result_tl để tạo danh sách lựa chọn thể loại trong form cập nhật.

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
    //Chỉ cho phép thực hiện các câu lệnh bên trong if khi cả 8 trường dữ liệu đều tồn tại trong mảng $_POST. 
    //Điều kiện này chưa kiểm tra dữ liệu có rỗng hay hợp lệ hay không.
) {
    $tenPhim = $_POST['tenPhim'];
    $quocGia = $_POST['quocGia'];
    $daoDien = $_POST['daoDien'];
    $theLoai = $_POST['theLoai'];
    $nam     = $_POST['nam'];
    $doTuoi  = $_POST['doTuoi'];
    $moTa    = $_POST['moTa'];
    $trailer = $_POST['trailer'];
    //Gán dữ liệu POST vào các biến
    if (
        !empty($tenPhim) &&
        !empty($quocGia) &&
        !empty($daoDien) &&
        !empty($theLoai) &&
        !empty($nam) &&
        !empty($doTuoi) &&
        !empty($moTa) &&
        !empty($trailer)
        //Kiểm tra các trường dữ liệu không được để trống   
    ) {
        // Giữ nguyên ảnh poster cũ nếu người dùng không chọn ảnh mới
        $poster_url = $phim['poster_url'];
        $uploadOk = 1;

        // Kiểm tra người dùng có chọn ảnh mới hay không. 
        //Nếu có, chương trình bắt đầu xử lý upload; nếu không, bỏ qua toàn bộ quá trình upload và giữ nguyên poster cũ.
        if (!empty($_FILES["fileToUpload"]["name"])) {
            $target_dir = "upload/"; //Xác định thư mục lưu poster mới
            $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            // basename(): Lấy phần tên file và phần mở rộng từ đường dẫn, loại bỏ phần đường dẫn thư mục phía trước.
            //Ghép đường dẫn thư mục upload/ với tên file để xác định vị trí lưu ảnh
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            //- $imageFileType: Biến lưu phần mở rộng của file.
            //- pathinfo(): Hàm lấy thông tin từ đường dẫn file.
            //- $target_file: Đường dẫn file cần phân tích.
            //- PATHINFO_EXTENSION: Tham số yêu cầu chỉ lấy phần mở rộng của file.
            //- strtolower(): Chuyển chuỗi thành chữ thường.
            //Lấy phần mở rộng của file và chuyển về chữ thường để thuận tiện cho việc kiểm tra định dạng ảnh.


            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]); //Kiểm tra file tải lên có dữ liệu hình ảnh mà PHP nhận diện được hay không
            if ($check === false) {
                echo "<p style='color: red; text-align: center;'>File không phải là ảnh.</p>";
                $uploadOk = 0; //Đánh dấu file không hợp lệ
            }

            if ($_FILES["fileToUpload"]["size"] > 1000000) {  //Lấy dung lượng file tải lên, tính bằng byte
                echo "<p style='color: red; text-align: center;'>File quá lớn.</p>";
                $uploadOk = 0;
            }

            if (
                $imageFileType != "jpg" && $imageFileType != "png"
                && $imageFileType != "jpeg" && $imageFileType != "gif" // Lấy dung lượng file tải lên, tính bằng byte
            ) {
                echo "<p style='color: red; text-align: center;'>Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.</p>";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) { //Chỉ tiến hành upload khi file vượt qua các bước kiểm tra trước đó.
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) { //Di chuyển ảnh từ vị trí lưu tạm của PHP vào thư mục upload/
                    $poster_url = $target_file; //Thay đường dẫn poster cũ bằng đường dẫn poster mới
                } else {
                    $uploadOk = 0; //false
                    echo "<p style='color: red; text-align: center;'>Tải ảnh thất bại.</p>";
                }
            }
        }

        if ($uploadOk == 1) { //hợp lệ
            $sql_update = "UPDATE `phim` --Tạo câu lệnh SQL để cập nhật 8 trường thông tin của bộ phim trong bảng phim
                           SET `ten_phim` = '$tenPhim',
                               `quoc_gia` = '$quocGia',
                               `dao_dien_id` = '$daoDien',
                               `nam` = '$nam',
                               `do_tuoi` = '$doTuoi',
                               `mo_ta` = '$moTa',
                               `trailer` = '$trailer',
                               `poster_url` = '$poster_url'
                           WHERE id = '$id'"; //WHERE đảm bảo chỉ cập nhật bộ phim được chọn, không cập nhật toàn bộ bảng.
            $result_update = mysqli_query($conn, $sql_update); //Gửi câu lệnh cập nhật đến Database và lưu kết quả thực thi vào $result_update

            if ($phim_tl) {
                $sql_update_tl = "UPDATE `phim_the_loai` SET `the_loai_id` = '$theLoai' WHERE `phim_id` = '$id'";
                //Nếu phim đã có liên kết thể loại, chương trình cập nhật ID thể loại hiện tại thành ID thể loại mới.
            } else {
                $sql_update_tl = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$id', '$theLoai')";
                //Nếu phim chưa có bản ghi liên kết thể loại, chương trình tạo một bản ghi mới trong bảng phim_the_loai để thiết lập liên kết giữa phim và thể loại.
            }
            $result_update_tl = mysqli_query($conn, $sql_update_tl); //lưu trạng thái mới

            if ($result_update && $result_update_tl) { //Chỉ xác định cập nhật thành công khi cả hai câu lệnh SQL đều thực thi thành công
                header("Location: index.php?page_layout=phim"); //chuyển hướng về phim.php
                exit();
            } else {
                echo "<p style='color: red; text-align: center;'> Lỗi SQL: " . mysqli_error($conn) . "</p>"; //báo lỗi nếu 1 trong 2 câu lệnh thất bại
            }
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

<form class="Form" action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
    <div class="i-text">
        <p><b>Tên Phim</b></p>
        <input type="text" name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" placeholder="Tên phim"> <!-- echo để lấy ttin đang có điền vào ô -->
    </div>

    <div class="i-text">
        <p><b>Đạo Diễn</b></p>
        <select name="daoDien">
            <option value="">Chọn đạo diễn</option> <!-- Tạo một lựa chọn trong danh sách -->
            <?php
            while ($dd = mysqli_fetch_assoc($result_dd)) { //Lấy danh sách đạo diễn từ Database ( $result_dd )
                $selected = ($dd['id'] == $phim['dao_dien_id']) ? 'selected' : '';
                //So sánh ID của từng đạo diễn với ID đạo diễn hiện tại của phim. Nếu trùng nhau, đánh dấu đạo diễn đó là lựa chọn mặc định trong form.
            ?>
                <option value="<?php echo $dd['id'] ?>" <?php echo $selected ?>>
                    <?php echo $dd['ho_ten'] ?>
                </option>
                //Mỗi đạo diễn được tạo thành một lựa chọn, trong đó giá trị gửi về PHP là ID đạo diễn, còn nội dung người dùng nhìn thấy là họ tên
            <?php
            }
            ?>
        </select>
    </div>

    <div class="i-text">
        <p><b>Ngày ra mắt</b></p>
        <input type="date" name="nam" value="<?php echo date('Y-m-d', strtotime($phim['nam'])) ?>">
        <!-- Lấy ngày ra mắt hiện tại của phim, chuyển về định dạng Y-m-d rồi hiển thị sẵn trong trường nhập ngày để người dùng có thể xem hoặc thay đổi. -->
    </div>

    <div class="i-text">
        <p><b>Poster hiện tại</b></p>
        <?php if (!empty($phim['poster_url'])) { ?> <!-- Chỉ hiển thị ảnh poster nếu phim đang có đường dẫn poster hợp lệ theo kiểm tra rỗng của PHP -->
            <img src="<?php echo $phim['poster_url'] ?>" alt="Poster" width="100" style="display: block; margin-bottom: 8px;">
        <?php } ?>
        <input type="file" name="fileToUpload"> <!--tạo trường mới cho code bên trên -->
    </div>

    <div>
        <button type="submit" name="submit">Cập nhật phim</button>
    </div>
</form>


Với capnhatphim.php
<?php
if (
    !empty($tenphim) &&
    !empty($quocgia) &&
    !empty($iddaodien) &&
    !empty($the_loai) &&
    !empty($nam) &&
    !empty($dotuoi) &&
    !empty($mota) &&
    !empty($trailer) &&
    //Kiểm tra các trường dữ liệu không được để trống   
    !empty($_FILES["fileToUpLoad"]["name"]) //ktra Tên file ảnh mà người dùng đã chọn k đc trống
) {
    //xử lí ảnh
    $target_dir = "upload/";
    $target_file = $target_dir . basename($_FILES["fileToUpLoad"]["name"]);

    $uploadOK = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    //kiểm tra xem file ảnh có hợp lệ hay k
    if (isset($_POST["submit"])) { //Chỉ thực hiện bước kiểm tra ảnh nếu dữ liệu POST có trường submit
        $check = getimagesize($_FILES["fileToUpLoad"]["tmp_name"]);
        if ($check !== false) {
            $uploadOK = 1;
        } else {
            echo "file không phải là ảnh.";
            $uploadOK = 0;
        } //Kiểm tra nội dung file có phải ảnh hay không. Nếu không phải ảnh, đặt $uploadOK = 0 để ngăn tải file lên.
    }

    //kiểm tra nếu file đã tồn tại
    if (file_exists($target_file)) { //Kiểm tra đường dẫn file "target_file" có tồn tại trên máy chủ hay không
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
                $phim_id = mysqli_insert_id($conn); //Lấy ID tự tăng vừa được tạo từ lần INSERT gần nhất trên kết nối $conn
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

?>

Với xoaphim.php
<?php
include_once 'connect.php';
$id = $_GET['id']; //lấy ID phim cần xóa

mysqli_query($conn, "DELETE FROM `phim_the_loai` WHERE phim_id = '$id'"); //Xóa dữ liệu trong bảng phim_the_loai, 2 bên liên kết với nhau
mysqli_query($conn, "DELETE FROM `phim` WHERE id = '$id'"); //Xóa phim trong bảng phim

header("Location: index.php?page_layout=phim"); //chuyển về trang phim sau khi xóa
?>





<script>
    function chayTrailer(linkYoutube) { //khai báo hàm với Tham số nhận vào, dùng để truyền đường dẫn video YouTube
        if (!linkYoutube) return; //k phải video, k có đg dẫn thì dừng 
        
        document.getElementById("anhBanner").style.display = "none"; //ẩn banner gốc

        let iframe = document.getElementById("videoTrailer"); //dùng let khai báo biến có thể thay đổi gtri, tìm videotrailer để gán
        iframe.style.display = "block";  //Hiển thị iframe để chuẩn bị phát video trailer
        iframe.src = linkYoutube + "?autoplay=1"; // đi link cho iframe + tự động phát
    }
</script>