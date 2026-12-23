<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

// ===== Kết nối CSDL (sửa cho đúng máy của bạn) =====
$host = 'localhost';
$db   = 'qlsinhvien';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ]);
    // Tự tạo database và bảng nếu chưa có
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4");
    $pdo->exec("USE `$db`");
    $pdo->exec("CREATE TABLE IF NOT EXISTS sinhvien (
        id INT AUTO_INCREMENT PRIMARY KEY,
        studentcode VARCHAR(20) NOT NULL UNIQUE,
        fullname VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        gender VARCHAR(10) NOT NULL
    )");
} catch (PDOException $ex) {
    die("Lỗi kết nối CSDL: " . htmlspecialchars($ex->getMessage()));
}

// Hàm chống XSS khi in dữ liệu ra HTML
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$error = '';
$form = (object)['id' => '', 'studentcode' => '', 'fullname' => '', 'phone' => '', 'gender' => 'Nam'];

// ===== Xử lý Lưu / Xóa / Sửa =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        $st = $pdo->prepare("DELETE FROM sinhvien WHERE id = ?");
        $st->execute([$_POST['id']]);
        header("Location: test-pdo4.php");
        exit;
    }

    $form = (object)[
        'id'          => $_POST['id'] ?? '',
        'studentcode' => trim($_POST['studentcode'] ?? ''),
        'fullname'    => trim($_POST['fullname'] ?? ''),
        'phone'       => trim($_POST['phone'] ?? ''),
        'gender'      => $_POST['gender'] ?? 'Nam',
    ];

    if ($form->studentcode === '' || $form->fullname === '') {
        $error = 'Vui lòng nhập Mã SV và Họ tên.';
    } else {
        try {
            $data = [$form->studentcode, $form->fullname, $form->phone, $form->gender];
            if ($form->id === '') {
                $st = $pdo->prepare("INSERT INTO sinhvien (studentcode, fullname, phone, gender) VALUES (?, ?, ?, ?)");
            } else {
                $st = $pdo->prepare("UPDATE sinhvien SET studentcode = ?, fullname = ?, phone = ?, gender = ? WHERE id = ?");
                $data[] = $form->id;
            }
            $st->execute($data);
            header("Location: test-pdo4.php?keyword=" . urlencode($form->fullname));
            exit;
        } catch (PDOException $ex) {
            $error = $ex->getCode() === '23000' ? 'Mã SV đã tồn tại.' : $ex->getMessage();
        }
    }
} elseif (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM sinhvien WHERE id = ?");
    $st->execute([$_GET['edit']]);
    $form = $st->fetch() ?: $form;
}

// ===== Lấy danh sách / tìm kiếm =====
$keyword = trim($_GET['keyword'] ?? '');
$students = [];
if ($keyword !== '') {
    $st = $pdo->prepare("SELECT * FROM sinhvien WHERE fullname LIKE ? ORDER BY id");
    $st->execute(["%$keyword%"]);
    $students = $st->fetchAll();
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý sinh viên</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container py-4" style="max-width:760px">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold mb-0">DANH SÁCH SINH VIÊN</h5>
        <a href="test-pdo4.php?add=1" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['add']) || $form->id !== '' || $error): ?>
    <form method="post" action="test-pdo4.php" class="row g-2 border rounded p-3 mb-3">
        <input type="hidden" name="id" value="<?= e($form->id) ?>">
        <div class="col-md-6"><input name="studentcode" class="form-control" placeholder="Mã SV" required value="<?= e($form->studentcode) ?>"></div>
        <div class="col-md-6"><input name="fullname" class="form-control" placeholder="Họ tên" required value="<?= e($form->fullname) ?>"></div>
        <div class="col-md-6"><input name="phone" class="form-control" placeholder="Điện thoại" value="<?= e($form->phone) ?>"></div>
        <div class="col-md-6">
            <select name="gender" class="form-select">
                <option>Nam</option>
                <option <?= $form->gender === "Nữ" ? "selected" : "" ?>>Nữ</option>
            </select>
        </div>
        <div><button class="btn btn-primary">Lưu</button> <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a></div>
    </form>
    <?php endif; ?>

    <form method="get" action="test-pdo4.php" class="d-flex gap-2 mb-3">
        <input name="keyword" class="form-control" placeholder="Nhập họ tên" value="<?= e($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>
    <?php if ($keyword !== ''): ?>
    <p class="small text-secondary">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover small align-middle">
        <thead><tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach ($students as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($s->studentcode) ?></td>
                <td><?= e($s->fullname) ?></td>
                <td><?= e($s->gender) ?></td>
                <td class="text-nowrap">
                    <a href="test-pdo4.php?edit=<?= e($s->id) ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <form method="post" action="test-pdo4.php" class="d-inline" onsubmit="return confirm('Xóa sinh viên này?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= e($s->id) ?>">
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>
</html>