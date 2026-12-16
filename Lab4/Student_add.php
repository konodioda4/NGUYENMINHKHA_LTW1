<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$message = "";
// Xử lý dữ liệu nếu người dùng nhấn nút Lưu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$student = new Student(
$_POST["studentCode"],
$_POST["fullName"],
$_POST["phone"],
$_POST["gender"]
);
if ($studentDAO->insert($student)) {
// điều hướng
header("Location: student_index.php");
exit
} else {
// Gán lỗi vào biến $message
$message = "Thêm sinh viên thất bại!";
}Lập trình web 1- PHP&MySQL – Lab 4
Tài liệu dành cho sinh viên thực hành | 2026 | Trang 18
}
?>
<div class="container mt-4">
<h2>Thêm sinh viên</h2>
// Hiển thị lỗi nếu có
<?php if(isset($message)){ ?>
<div class="alert alert-danger">
<?= $message ?>
</div>
<?php } ?>
<form method="post">
<div class="mb-3">
<label>Mã sinh viên</label>
<input
type="text"
name="studentCode"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Họ và tên</label>
<input
type="text"
name="fullName"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Số điện thoại</label>
<input
type="text"
name="phone"
class="form-control">
</div>
<div class="mb-3">
<label>Giới tính</label>
<div class="form-check">
<input
class="form-check-input"
type="radio"
name="gender"
value="Nam"
checked>
<label class="form-check-label">
Nam
</label>
</div>
<div class="form-check">
<input
class="form-check-input"
type="radio"
name="gender"
value="Nữ">
<label class="form-check-label">
Nữ
</label>
</div>
</div>
<button class="btn btn-primary">
Lưu
</button>
<a href="student_index.php"
class="btn btn-secondary">
Quay lại
</a>
</form>
</div>