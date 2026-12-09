<?php
require_once __DIR__ . "/includes/header.php";

if (!class_exists('Student')) {
    class Student {
        public $id;
        public $fullname;
        public $age;
        public $email;
        public $gender;
        public $mclass;

        public function __construct($id, $fullname, $age, $email, $gender, $mclass) {
            $this->id = $id;
            $this->fullname = $fullname;
            $this->age = $age;
            $this->email = $email;
            $this->gender = $gender;
            $this->mclass = $mclass;
        }

        public function getGenderText() {
            return ($this->gender == "1") ? "Nam" : (($this->gender == "2") ? "Nữ" : "Khác");
        }
    }
}
$students = [
    new Student("SV01", "Nguyễn Văn An", 20, "an.nv@example.com", "1", "CNTT1"),
    new Student("SV02", "Trần Thị Bình", 21, "binh.tt@example.com", "2", "CNTT1"),
    new Student("SV03", "Lê Hoàng Cường", 19, "cuong.lh@example.com", "1", "CNTT2"),
    new Student("SV04", "Phạm Minh Dung", 20, "dung.pm@example.com", "2", "KTPM1"),
    new Student("SV05", "Hoàng Đức Em", 22, "em.hd@example.com", "1", "CNTT2"),
    new Student("SV06", "Vũ Thị Phương", 20, "phuong.vt@example.com", "2", "KTPM1"),
    new Student("SV07", "Đặng Quốc Gia", 21, "gia.dq@example.com", "3", "CNTT1"),
    new Student("SV08", "Bùi Ngọc Hân", 19, "han.bn@example.com", "2", "CNTT2"),
    new Student("SV09", "Đỗ Văn Hùng", 20, "hung.dv@example.com", "1", "KTPM1"),
    new Student("SV10", "Ngô Thanh Lan", 21, "lan.nt@example.com", "2", "CNTT1"),
];

$keyword = trim($_GET['keyword'] ?? '');
$gender = $_GET['gender'] ?? '';
$mclass = $_GET['mclass'] ?? '';
$errors = [];
$results = [];

if (isset($_GET['search'])) {
    if (mb_strlen($keyword) > 50) {
        $errors[] = "Từ khóa họ tên không được vượt quá 50 ký tự.";
    }
    if (!in_array($gender, ['', '1', '2', '3'])) {
        $errors[] = "Giá trị giới tính không hợp lệ.";
    }
    if (!in_array($mclass, ['', 'CNTT1', 'CNTT2', 'KTPM1'])) {
        $errors[] = "Lớp học được chọn không hợp lệ.";
    }
}
if (count($errors) === 0) {
    foreach ($students as $sv) {
        // Kiểm tra điều kiện họ tên (tìm gần đúng, không phân biệt hoa thường)
        $matchName = ($keyword === '') || (mb_stripos($sv->fullname, $keyword) !== false);
        
        // Kiểm tra điều kiện giới tính
        $matchGender = ($gender === '') || ($sv->gender === $gender);
        
        // Kiểm tra điều kiện lớp
        $matchClass = ($mclass === '') || ($sv->mclass === $mclass);

        if ($matchName && $matchGender && $matchClass) {
            $results[] = $sv;
        }
    }
}
?>

<section class="mb-5 shadow p-4 mx-auto" style="max-width: 900px;">
    <h2 class="mb-4 text-center">Tìm kiếm thông tin sinh viên</h2>

    <!-- Form tìm kiếm sử dụng phương thức GET -->
    <form action="student-search.php" method="get" class="row g-3 mb-4">
        <div class="col-md-5">
            <label for="keyword" class="form-label">Họ và tên</label>
            <input type="text" class="form-control" id="keyword" name="keyword" 
                   placeholder="Nhập tên sinh viên..." 
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>

        <div class="col-md-3">
            <label for="gender" class="form-label">Giới tính</label>
            <select class="form-select" id="gender" name="gender">
                <option value="" <?= ($gender === '') ? 'selected' : '' ?>>-- Tất cả --</option>
                <option value="1" <?= ($gender === '1') ? 'selected' : '' ?>>Nam</option>
                <option value="2" <?= ($gender === '2') ? 'selected' : '' ?>>Nữ</option>
                <option value="3" <?= ($gender === '3') ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="mclass" class="form-label">Lớp</label>
            <select class="form-select" id="mclass" name="mclass">
                <option value="" <?= ($mclass === '') ? 'selected' : '' ?>>-- Tất cả --</option>
                <option value="CNTT1" <?= ($mclass === 'CNTT1') ? 'selected' : '' ?>>CNTT1</option>
                <option value="CNTT2" <?= ($mclass === 'CNTT2') ? 'selected' : '' ?>>CNTT2</option>
                <option value="KTPM1" <?= ($mclass === 'KTPM1') ? 'selected' : '' ?>>KTPM1</option>
            </select>
        </div>

        <div class="col-12 d-flex justify-content-center gap-3 mt-4">
            <button type="submit" name="search" value="1" class="btn btn-primary px-4">Tìm kiếm</button>
            <a href="student-search.php" class="btn btn-secondary px-4">Làm mới</a>
        </div>
    </form>

    <!-- Hiển thị thông báo lỗi nếu đầu vào không hợp lệ -->
    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <!-- Hiển thị số lượng sinh viên tìm được -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Kết quả tìm kiếm</h5>
            <span class="badge bg-info text-dark fs-6">Tìm thấy: <?= count($results) ?> sinh viên</span>
        </div>

        <!-- Kiểm tra và hiển thị bảng kết quả -->
        <?php if (count($results) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Mã SV</th>
                            <th>Họ và tên</th>
                            <th>Tuổi</th>
                            <th>Email</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $sv): ?>
                            <tr>
                                <td class="text-center"><?= htmlspecialchars($sv->id) ?></td>
                                <td><?= htmlspecialchars($sv->fullname) ?></td>
                                <td class="text-center"><?= htmlspecialchars($sv->age) ?></td>
                                <td><?= htmlspecialchars($sv->email) ?></td>
                                <td class="text-center"><?= htmlspecialchars($sv->getGenderText()) ?></td>
                                <td class="text-center"><?= htmlspecialchars($sv->mclass) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                Không tìm thấy sinh viên nào phù hợp với điều kiện tìm kiếm.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
