<?php require_once __DIR__ ."/includes/header.php";?>
<section class="mb-5 shadow p-3 mx-auto" style ="max-width:500px;">
    <h2>Thông tin sinh viên</h2>
    <form action="form-post.php" method="post">
        <div class="mb-3">
            <label for ="fullname">Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" required>
        </div>
        <div class="mb-3">
            <label for="age">Tuổi</label>
            <input type="number" class="form-control" id="age" name="age" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <!-- Bổ sung Radio và Select ***-->
        <div class="mb-3 mt-3">
            <label for="">Giới tính: </label>
            <div class="form-check-inline">
                <input type="radio" class="form-check-input" id="gender1" name="gender" value="1" checked>
                <label class="form-check-label" for="gender1">Nam</label>
            </div>
            <div class="form-check-inline">
                <input type="radio" class="form-check-input" id="gender2" name="gender" value="2">
                <label class="form-check-label" for="gender2">Nữ</label>
            </div>
            <div class="form-check-inline">
                <input type="radio" class="form-check-input" id="gender3" name="gender" value="3">
                <label class="form-check-label" for="gender3">Khác</label>
            </div>
        </div>
        <div class="mb-3">
            <label for="mclass">Lớp</label>
            <select class="form-select" id="mclass" name="mclass">
                <option value="CNTT1">CNTT1</option>
                <option value="CNTT2">CNTT2</option>
                <option value="KTPM1">KTPM1</option>
            </select>
        </div>
        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">Gửi</button>
            <button type="reset" class="btn btn-secondary">Làm lại</button>
        </div>
    </form>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ Form
    $fullname = trim($_POST['fullname'] ?? '');
    $age = $_POST['age'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    // Kiểm tra họ và tên
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }
    // Kiểm tra Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (isset($_POST['fullname'])) {
        $fullname = $_POST['fullname'] ?? '';
        $age = $_POST['age'] ?? '';
        $email = $_POST['email'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $mclass = $_POST['mclass'] ?? '';
        $genderText = ($gender == "1") ? "Nam" :
        (($gender == "2") ? "Nữ" : "Khác");
    }
}
?>
<?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger mt-4">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <!-- Hiển thị bảng thông tin sinh viên -->
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Họ và tên</th>
                        <td><?= htmlspecialchars($fullname) ?></td>
                    </tr>
                    <tr>
                        <th>Tuổi</th>
                        <td><?= htmlspecialchars($age) ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($email) ?></td>
                    </tr>
                    <tr>
                        <th>Giới tính</th>
                        <td><?= htmlspecialchars($genderText) ?></td>
                    </tr>
                    <tr>
                        <th>Lớp</th>
                        <td><?= htmlspecialchars($mclass) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

</section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
