<?php
include_once 'connect.php';

$sql = "SELECT phim.*, dao_dien.ho_ten AS ten_dao_dien, the_loai.ten_the_loai AS the_loai 
            FROM phim 
            LEFT JOIN dao_dien ON phim.dao_dien_id = dao_dien.id 
            LEFT JOIN phim_the_loai ON phim.id = phim_the_loai.phim_id
            LEFT JOIN the_loai ON phim_the_loai.the_loai_id = the_loai.id
            ORDER BY phim.id DESC";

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

    .phim {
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

<a href="index.php?page_layout=themphim" class="phim">THÊM PHIM</a>
<table>
    <tr>
        <th>ID</th>
        <th>Tên phim</th>
        <th>Quốc gia</th>
        <th>Đạo diễn</th>
        <th>Thể loại</th>
        <th>Năm ra mắt</th>
        <th>Giới hạn độ tuổi</th>
        <th>Mô tả</th>
        <th>Trailer</th>
        <th>Poster</th>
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
</table>