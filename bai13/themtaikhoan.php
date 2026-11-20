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
            color: blue;

            font-size: 15px;
        }
    </style>
</head>

<body>

    <div style="text-align: center;">
        <h1 class="tieu-de">ĐĂNG KÝ</h1>
    </div>


    <form class="Form" action="index.php?page_layout=themtaikhoan" method="POST">
        <div class="">
            <p><b>Đăng Nhập</b></p>
            <input type="text" name="tendangnhap" id="" placeholder=" Tên đăng nhập">
        </div>

        <div class="">
            <p><b>Mật Khẩu</b></p>
            <input type="password" name="matkhau" id="" placeholder=" Mật khẩu">
        </div>

        <div class="">
            <p><b>Email</b></p>
            <input type="email" name="email" id="" placeholder=" Email">
        </div>

        <div class="">
            <p><b>Họ tên</b></p>
            <input type="text" name="hoten" id="" placeholder=" Họ tên">
        </div>

        <div class="">
            <p><b>Số điện thoại</b></p>
            <input type="tel" name="sdt" id="" placeholder=" Số điện thoại">
        </div>

        <div class="">
            <p><b>Ngày sinh</b></p>
            <input type="date" name="ngaysinh" id="" placeholder=" Ngày sinh">
        </div>

        <div class="">
            <p><b>Giới tính</b></p>
            <select name="gioitinh" id="">
                <option value="" disabled selected>Chọn giới tính</option>
                <option value="1">Nam</option>
                <option value="0">Nữ</option>
            </select>
        </div>

        <div>
            <button type="submit" name="themtk">Thêm tài khoản</button>
        </div>
    </form>

    <?php
    include 'connect.php';

    if (
        isset($_POST['tendangnhap']) &&
        isset($_POST['matkhau']) &&
        isset($_POST['email']) &&
        isset($_POST['hoten']) &&
        isset($_POST['sdt']) &&
        isset($_POST['ngaysinh']) &&
        isset($_POST['gioitinh'])
    ) {
        $tendangnhap = $_POST['tendangnhap'];
        $matkhau = $_POST['matkhau'];
        $email = $_POST['email'];
        $hoten = $_POST['hoten'];
        $sdt = $_POST['sdt'];
        $ngaysinh = $_POST['ngaysinh'];
        $gioitinh = $_POST['gioitinh'];

        if (!empty($tendangnhap) && !empty($matkhau)  && !empty($email) && !empty($hoten) && !empty($sdt) && !empty($ngaysinh) && !empty($gioitinh)) {
            //người dùng nhập đủ thông tin

            $sql = "INSERT INTO `nguoi_dung`( `ten_dang_nhap`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`, `so_dien_thoai`, `gioi_tinh`) 
            VALUES ('$tendangnhap','$matkhau','$email','$hoten','$ngaysinh','$sdt','$gioitinh')";

            $result = mysqli_query($conn, $sql);
            if ($result) {
                // header("location:index.php?page_layout=taikhoan");
            }
        } else {
            //người dùng nhập đủ thông tin
            echo "<p style='color: red'> vui lòng nhập đầy đủ thông tin </p>";
        }
    }
    ?>
</body>

</html>