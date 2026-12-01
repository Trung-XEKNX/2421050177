<link rel="stylesheet" href="style.css">
<?php
include_once 'connect.php';
$sql = "SELECT * FROM `phim` ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$ds_phim = mysqli_fetch_all($result, MYSQLI_ASSOC); 
?>

<main>
    <div class="banner">
        <img id="anhBanner" src="/anh/banner.png">

        <iframe id="videoTrailer" style="display: none;" src="" title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
        </iframe>
    </div>

    <div class="danh-sach-phim">
        <div class="the-loai">
            <b>có thể bạn chưa xem</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Phim hài hước</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Hoạt hình</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Mọi người đang xem</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Top 10 phim Trẻ em Việt Nam hôm nay</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Giáo dục và giải trí</b>
        </div>
        <div class="phim">
            <?php foreach ($ds_phim as $row) { ?>
                <img src="<?php echo $row['poster_url']; ?>" onclick="chayTrailer('<?php echo $row['trailer']; ?>')">
            <?php } ?>
        </div>
        <div class="the-loai">
            <b>Nhân vật</b>
        </div>
        <div class="nhan-vat">
            <img src="/anh/avt1.jpg" alt="#">
            <img src="/anh/avt2.jpg" alt="# ">
            <img src="/anh/avt3.jpg" alt="#">
            <img src="/anh/avt4.jpg" alt="#">
            <img src="/anh/avt5.jpg" alt="#">
            <img src="/anh/avt1.jpg" alt="#">
            <img src="/anh/avt2.jpg" alt="#">
            <img src="/anh/avt3.jpg" alt="#">
            <img src="/anh/avt4.jpg" alt="#">
        </div>
    </div>
</main>

<footer>
    <div>
        <a href="#">Mô tả âm thanh</a>
        <a href="#">Việc làm</a>
        <a href="#">Tùy chọn cookie</a>
        <a href="#">1997 - 2026 Netflix, Inc.</a>
    </div>
    <div>
        <a href="#">Thẻ quà tặng</a>
        <a href="#">Điều khoản sử dụng</a>
        <a href="#">Thông tin doanh nghiệp</a>
    </div>
    <div>
        <a href="#">Trung tâm đa phương tiện</a>
        <a href="#">Quyền riêng tư</a>
        <a href="#">Liên hệ với chúng tôi</a>
    </div>
    <div>
        <a href="#">Quan hệ nhà đầu tư</a>
        <a href="#">Thông báo pháp lý</a>
    </div>
</footer>

<script>
    function chayTrailer(linkYoutube) { //khai báo hàm 
        if (!linkYoutube) return; 
        //ẩn banner gốc
        document.getElementById("anhBanner").style.display = "none";

        let iframe = document.getElementById("videoTrailer");
        iframe.style.display = "block";
        iframe.src = linkYoutube + "?autoplay=1";
    }
</script>