    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            .khoi{
                border: 1px solid black;
                border-radius: 10px;
                width: 400px;
                height: 270px;
                margin: 20vh auto;
                background-color: antiquewhite;
            }
            input{
                padding: 5px 0;
                margin: 10px 0;
                font-size: large;

                
            }
            form{
                padding: 10px;

            }
            h1{
                margin: 10px;
            }
            button{
                margin-top: 20px;
                font-size: large;
            }
        </style>

    </head>
    <body>
        <div class="khoi">
            <div style="width:80%; margin: auto; text-align: center;" class="">
                <h1>Đăng nhập</h1>
                <form action="dangnhap.php" method="POST">
                    <div>
                        <input type="text" name="tenDangNhap" id="" placeholder=" Tên đăng nhập">
                    </div>
                    <div>
                        <input type="password" name="matKhau" id="" placeholder=" Mật khẩu">
                    </div>
                    <div>
                        <button type="submit"> SUBMIT </button>
                    </div>
                </form>
            </div>
        </div>
        <?php
        //sử dụng include để nối 2 file php
        include 'connect.php';
            if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {
                $tenDangNhap = $_POST ['tenDangNhap'];
                $matKhau = $_POST ['matKhau'];

                $sql = "SELECT * from nguoi_dung where ten_dang_nhap = '$tenDangNhap' and mat_khau = '$matKhau'";

                $result = mysqli_query($conn,$sql);

                if (mysqli_num_rows($result)>0){
                    session_start();
                    $_SESSION['dangnhap'] = "thanhcong";
                    header("Location: index.php");
                }
                else{
                    echo "Tên đăng nhập hoặc mật khẩu không chính xác";
                }
            }
        ?>
    </body>
    </html>