<?php
include 'connect.php';
$id = $_GET['id'];
$sql = "DELETE FROM `the_loai` WHERE id = '$id'";
mysqli_query($conn, $sql);
echo "<script>window.location.href = 'index.php?page_layout=theloai';</script>";
