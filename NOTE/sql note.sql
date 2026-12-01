-- XEM DANH SÁCH DATABASE
SHOW DATABASES;                 -- Hiển thị tất cả database

-- TẠO DATABASE
CREATE DATABASE tufblog;        -- Tạo database tên tufblog

-- SỬ DỤNG DATABASE
USE tufblog;                    -- Chọn database để thao tác

-- XÓA DATABASE
DROP DATABASE tufblog;          -- Xóa toàn bộ database

-- KIỂM TRA DATABASE ĐANG SỬ DỤNG
SELECT DATABASE();              -- Trả về tên database hiện tại


-- TẠO BẢNG NGƯỜI DÙNG
create table if not EXISTS user -- kiểm tra xem đã tồn tại bảng user chưa, có r thì k tạo 

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL, --not null = k đc để trống gtri khi điền 
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- tạo một cột dùng để lưu thời điểm bản ghi được tạo
);

-- TẠO BẢNG BÀI VIẾT
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PRIMARY KEY
id INT PRIMARY KEY;             -- Khóa chính, định danh duy nhất

-- AUTO_INCREMENT
id INT AUTO_INCREMENT;          -- Tự động tăng ID

-- NOT NULL
username VARCHAR(50) NOT NULL;  -- Không được để trống

-- UNIQUE
email VARCHAR(100) UNIQUE;      -- Không được trùng email

-- DEFAULT
status TINYINT DEFAULT 1;       -- Giá trị mặc định là 1

-- FOREIGN KEY
FOREIGN KEY (user_id) REFERENCES users(id);
                                -- Khóa ngoại liên kết bảng users

-- CHECK
age INT CHECK (age >= 18);      -- Giới hạn điều kiện giá trị



INSERT INTO `the_loai`( `ten_the_loai`) VALUES ('viễn tưởng');

DELETE FROM `the_loai` WHERE id = 3;

SELECT p.ten_phim, dd.ho_ten as 'dao_dien', tl.ten_the_loai FROM 'phim' p 
JOIN 'dao_dien' dd
on p.dao_dien_id = dd.id
JOIN 'phim_the_loai' ptl
on p.id = ptl.phim_id
JOIN the_loai tl
on tl.id =ptl.the_loai_id
WHERE p.id = 1;

CÁC CÂU LỆNH DB ĐƯỢC SỬ DỤNG TRONG PHP 

mysqli_connect($host, $user, $pass, $db) = Mở kết nối từ PHP tới MySQL, trả về biến $conn
mysqli_set_charset($conn, "utf8mb4") = Ép bảng mã tiếng Việt có dấu để không lỗi font
mysqli_connect_error() = Lấy thông báo lỗi nếu kết nối ban đầu thất bại
mysqli_query($conn, $sql) =  Gửi câu lệnh $sql sang MySQL để thực thi
mysqli_fetch_assoc($result) = Lấy 1 dòng dữ liệu dưới dạng mảng kết hợp ($row['ten_cot'])
mysqli_fetch_array($result) = Tương tự fetch_assoc, lấy từng dòng để lặp trong while
mysqli_num_rows($result) = Đếm xem câu lệnh SELECT trả về bao nhiêu dòng
mysqli_insert_id($conn) =  Lấy ngay cái id tự tăng của dòng vừa INSERT xong
mysqli_error($conn) = In ra lỗi chi tiết nếu câu lệnh SQL viết sai cú pháp


lấy toàn bộ bảng:
SELECT * FROM `nguoi_dung` 

Lấy 1 dòng theo điều kiện WHERE:
SELECT * FROM `phim` WHERE id = '$id' 

Nối nhiều bảng bằng LEFT JOIN và sắp xếp ORDER BY:
SELECT phim.*, dao_dien.ho_ten AS ten_dao_dien
FROM phim
LEFT JOIN dao_dien ON phim.dao_dien_id = dao_dien.id
ORDER BY phim.id DESC

Thêm dữ liệu mới (INSERT INTO) — Dùng cho các trang them...:
INSERT INTO `the_loai` (`ten_the_loai`) VALUES ('$theloai')

Cập nhật dữ liệu (UPDATE) — Dùng cho các trang capnhat... (luôn phải có WHERE):
UPDATE `the_loai` SET `ten_the_loai` = '$tentheloai' WHERE id = '$id'

Xóa dữ liệu (DELETE FROM) — Dùng cho các trang xoa... (luôn phải có WHERE):
DELETE FROM `phim` WHERE id = '$id'