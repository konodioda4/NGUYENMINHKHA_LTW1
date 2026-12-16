<?php
require_once __DIR__ . "/dao/StudentDAO.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}
$dao = new StudentDAO();
$id = (int)($_POST["id"] ?? 0);
$error = "Sinh viên không tồn tại.";

if ($id > 0 && $dao->getById($id) !== null) {
    try {
        if ($dao->delete($id)) {
            header("Location: student_index.php");
            exit;
        }
        $error = "Xóa thất bại!";
    } catch (mysqli_sql_exception $ex) {
        $error = "Xóa thất bại!";
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger"><?= $error ?></div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
