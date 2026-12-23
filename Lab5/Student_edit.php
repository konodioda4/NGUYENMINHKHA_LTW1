<?php
require_once __DIR__ . "/dao/StudentDao.php";

if (!function_exists("studentFromPost")) {
    function studentFromPost() {
        return new Student(
            trim($_POST["studentCode"] ?? ""),
            trim($_POST["fullName"] ?? ""),
            trim($_POST["phone"] ?? ""),
            $_POST["gender"] ?? "Nam"
        );
    }
}
if (!function_exists("validateStudent")) {
    function validateStudent($student) {
        $errors = [];
        if ($student->studentCode === "") $errors[] = "Vui lòng nhập mã sinh viên.";
        if ($student->fullName === "") $errors[] = "Vui lòng nhập họ và tên.";
        return $errors;
    }
}

$dao = new StudentDAO();
$id = (int)($_GET["id"] ?? 0);
$student = $dao->getById($id);
$errors = [];

if ($student !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
    $student = studentFromPost();
    $student->id = $id;
    $errors = validateStudent($student);
    if (!$errors) {
        try {
            $dao->update($student);
            header("Location: student_index.php");
            exit;
        } catch (mysqli_sql_exception $ex) {
            $errors[] = $ex->getCode() === 1062 ? "Mã sinh viên đã tồn tại." : "Cập nhật thất bại!";
        }
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <?php if ($student === null): ?>
        <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    <?php else: ?>
        <h2>Cập nhật sinh viên</h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" required
                       value="<?= htmlspecialchars($student->studentCode ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullName" class="form-control" required
                       value="<?= htmlspecialchars($student->fullName ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($student->phone ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <label class="me-3">
                    <input type="radio" name="gender" value="Nam" <?= ($student->gender ?? "Nam") !== "Nữ" ? "checked" : "" ?>> Nam
                </label>
                <label>
                    <input type="radio" name="gender" value="Nữ" <?= ($student->gender ?? "") === "Nữ" ? "checked" : "" ?>> Nữ
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>