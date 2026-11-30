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
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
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