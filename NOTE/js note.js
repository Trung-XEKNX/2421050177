<script src="script.js"></script> //dùng bên html để kết nối vào file js

// HIỂN THỊ THÔNG TIN
console.log("Hello");          // Hiển thị thông tin trong Console (F12)
console.info("Thông tin");     // Hiển thị thông tin
console.clear();               // Xóa nội dung Console

document.writeln("<br>");



// TƯƠNG TÁC VỚI NGƯỜI DÙNG
alert("Xin chào");              // Hiển thị hộp thoại thông báo
confirm("Bạn có chắc chắn?");   // Hiển thị hộp thoại xác nhận (OK / Cancel)
prompt("Nhập tuổi");            // Hiển thị hộp thoại nhập dữ liệu
// prompt() trả về chuỗi (string), hoặc null nếu nhấn Cancel


// KHAI BÁO BIẾN
var name = "Trung";          // Khai báo biến kiểu cũ, phạm vi function
let age = 20;               // Khai báo biến có thể thay đổi giá trị
age = 21;                  // Gán lại giá trị
const PI = 3.14;          // Khai báo hằng số, không thể gán lại


// KIỂM TRA KIỂU DỮ LIỆU
typeof name;              // Trả về kiểu dữ liệu của biến
console.log(typeof age);  // Hiển thị kiểu dữ liệu


// ÉP KIỂU DỮ LIỆU
Number("123");            // Chuyển thành số
String(123);              // Chuyển thành chuỗi
Boolean(1);               // Chuyển thành true/false
parseInt("123");          // Chuyển thành số nguyên
parseFloat("12.5");       // Chuyển thành số thực


// KIỂU DỮ LIỆU CƠ BẢN
let name = "Nguyen Quoc Trung";   // String: Chuỗi
let age1 = 20;                // Number: Số
let isStudent = true;        // Boolean: Đúng / Sai

// KIỂU DỮ LIỆU PHỨC TẠP
let person = {               // Object: Đối tượng
    name: "Trung",
    age: 20
};
let numbers = [1, 2, 3];     // Array: Mảng


// TOÁN TỬ 3 NGÔI
let phanloai = age >= 18 ? "Người lớn" : "Trẻ em";

// KHAI BÁO HÀM
function sayHello() {
    console.log("Xin chào");
}
sayHello(); // GỌI HÀM

// HÀM CÓ THAM SỐ
function greeting(name) {
    console.log("Xin chào " + name);
}
greeting("An");

// HÀM CÓ GIÁ TRỊ TRẢ VỀ
function sum(a, b) {
    return a + b;
}
let result = sum(5, 3);

// GIÁ TRỊ MẶC ĐỊNH
function welcome(name = "Bạn") {
    console.log("Xin chào " + name);
}
// ví dụ chi tiết ở bài 8


// TRUY XUẤT PHẦN TỬ HTML
document.getElementById("title");       // Lấy phần tử theo ID
document.getElementsByClassName("box"); // Lấy các phần tử theo class
document.getElementsByTagName("p");     // Lấy phần tử theo tên thẻ
document.querySelector(".box");         // Lấy phần tử đầu tiên khớp CSS selector
document.querySelectorAll(".box");      // Lấy tất cả phần tử khớp CSS selector
// ví dụ chi tiết ở bài 9


//Chọn phần tử
    `document.getElementById('id_name')`
    `document.getElementsByClassName('class_name')[0]`
    `document.getElementsByTagName('iframe')[0]`
    `document.querySelector('.class_name')` //(lấy phần tử đầu tiên khớp selector)*
    `document.querySelectorAll('.item')` //(lấy danh sách tất cả phần tử khớp)*

//Thay đổi nội dung & thuộc tính
    `el.innerHTML = "<b>Nội dung mới</b>";` //(hoặc`el.textContent = "Chữ thuần";`)
    `el.src = "img/moi.jpg";`
    `el.value = "Giá trị mới";` //(dùng cho`<input>`, `<select>`)
    `el.style.color = "red";`
    `el.classList.add("active");` / `el.classList.remove("active");` / `el.classList.toggle("active");`