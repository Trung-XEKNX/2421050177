<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            width: 100%;
            background: white;
            margin-top: 20px;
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
            display: inline-block;
            align-items: center;
            justify-content: center;
            display: flex;

        }

        .cap-nhat,
        .xoa {
            color: black;
            font-family: Arial, Helvetica, sans-serif;
        }
    </Style>
</head>

<body>
    <a href="index.php?page_layout=themtheloai" class="theloai">THÊM THỂ LOẠI</a>
    <?php
    include 'connect.php';

    $sql = "select * from the_loai";
    $result = mysqli_query($conn, $sql);
    ?>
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
</body>

</html>