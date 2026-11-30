<?php
ob_start();
session_start();
if (!isset($_SESSION['dangnhap'])) {
    header("Location: dangnhap.php");
    exit();
}
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        * {
            padding: 0;
            margin: 0;
        }

        ul {
            display: flex;
            align-items: center;
            gap: 40px;
            background-color: #191A1B;
            list-style: none;
            font-size: larger;
            padding: 20px;
        }

        a {
            color: white;
            text-decoration: none;
            margin: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php?page_layout=trangchu">Trang chủ</a></li>
                <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
                <li><a href="index.php?page_layout=danhmuc">Thể loại</a></li>
                <li><a href="index.php?page_layout=phim">Phim</a></li>
            </ul>
        </nav>
    </header>
    <?php
    if (isset($_GET['page_layout'])) { 
        $page  = $_GET['page_layout'];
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
            case 'themtaikhoan':
                include 'themtaikhoan.php';
                break;
            case 'themphim':
                include 'themphim.php';
                break;
            case 'themtheloai':
                include 'themtheloai.php';
                break;
            case 'capnhattaikhoan':
                include 'capnhattaikhoan.php';
                break;
            case 'xoataikhoan':
                include 'xoataikhoan.php';
                break;
            case 'capnhatphim':
                include 'capnhatphim.php';
                break;
            case 'xoaphim':
                include 'xoaphim.php';
                break;
            case 'capnhattheloai':
                include 'capnhattheloai.php';
                break;
            case 'xoatheloai':
                include 'xoatheloai.php';
                break;
        }
    }
    else{
        include 'trangchu.php';
    }
    ?>
</body>

</html>