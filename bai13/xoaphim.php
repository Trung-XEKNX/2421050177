<?php
include_once 'connect.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM `phim_the_loai` WHERE phim_id = '$id'");
mysqli_query($conn, "DELETE FROM `phim` WHERE id = '$id'");

header("Location: index.php?page_layout=phim");
?>