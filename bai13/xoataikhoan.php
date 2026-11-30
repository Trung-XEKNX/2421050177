<?php
include_once 'connect.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM `nguoi_dung` WHERE id = '$id'");

header("Location: index.php?page_layout=taikhoan");
?>