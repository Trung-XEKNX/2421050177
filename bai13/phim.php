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

        .phim {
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
    <a href="index.php?page_layout=themphim" class="phim">THÊM PHIM</a>
    <?php
    include 'connect.php';


    $sql="SELECT phim.*, dao_dien.ho_ten AS ten_dao_dien, the_loai.ten_the_loai AS the_loai FROM phim 
    JOIN dao_dien ON phim.dao_dien_id = dao_dien.id 
    JOIN phim_the_loai ON phim.id = phim_the_loai.phim_id
    JOIN the_loai ON phim_the_loai.the_loai_id = the_loai.id";
      
    $result = mysqli_query($conn, $sql); 
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên phim</th>
            <th>Quốc gia</th>
            <th>Đạo diễn</th>
            <th>Thể loại</th>
            <th>Năm ra mắt</th>
            <th>Giới hạn độ tuổi</th>
            <th>Chức năng</th>

        </tr>
        <?php
        while ($row = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ten_phim'] ?></td>
                <td><?php echo $row['quoc_gia'] ?></td>
                <td><?php echo $row['ten_dao_dien'] ?></td>
                <td><?php echo $row['the_loai'] ?></td>
                <td><?php echo $row['nam'] ?></td>
                <td><?php echo $row['do_tuoi'] ?></td>
                <td>
                    <a class="cap-nhat" href="index.php?page_layout=capnhatphim&id=<?php echo $row['id'] ?>">cập nhật</a>
                    <a class="xoa" href="index.php?page_layout=xoaphim&id=<?php echo $row['id'] ?>">xóa</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>