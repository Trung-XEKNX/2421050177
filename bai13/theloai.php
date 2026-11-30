<?php
include_once 'connect.php';

$sql = "SELECT * FROM the_loai";
$result = mysqli_query($conn, $sql);
?>
<style>
    table {
        width: 100%;
        background: white;
        margin-top: 20px;
        border-collapse: collapse;
    }

    th {
        background-color: antiquewhite;
        padding: 10px;
    }

    td {
        padding: 8px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    .theloai {
        color: black;
        font-size: large;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
        display: flex;
        font-weight: bold;
    }

    .cap-nhat,
    .xoa {
        color: black;
        font-family: Arial, Helvetica, sans-serif;
    }
</style>

<a href="index.php?page_layout=themtheloai" class="theloai">THÊM THỂ LOẠI</a>

<table>
    <tr>
        <th>ID</th>
        <th>Tên thể loại</th>
        <th>Chức năng</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_array($result)) {
    ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td>
                <a class="cap-nhat" href="index.php?page_layout=capnhattheloai&id=<?php echo $row['id'] ?>">cập nhật</a>
                <a class="xoa" href="index.php?page_layout=xoatheloai&id=<?php echo $row['id'] ?>">xóa</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>