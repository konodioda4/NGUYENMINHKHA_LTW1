<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/functions.php";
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
        <?php require __DIR__ . "/includes/student_form.php"; ?>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
