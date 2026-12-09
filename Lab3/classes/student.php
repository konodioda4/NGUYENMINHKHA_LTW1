<?php
class student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    // ===== Constructor =====
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
    }

    // ===== Methods =====

    /**
     * Tính tổng điểm 3 môn.
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp;
    }

    /**
     * Tuổi của sinh viên = năm hiện tại - năm sinh.
     * @return int
     */
    public function getAge(): int
    {
        return (int) date('Y') - $this->birthYear;
    }

    /**
     * Điểm trung bình của 3 môn (tái sử dụng getTotalScore()).
     * @return float
     */
    public function getAverage(): float
    {
        return $this->getTotalScore() / 3;
    }

    /**
     * Xếp loại theo điểm trung bình (tái sử dụng getAverage()).
     *  - Xuất sắc: >= 9.0
     *  - Giỏi:     8.0 <= TB < 9.0
     *  - Khá:      6.5 <= TB < 8.0
     *  - Trung bình: 5.0 <= TB < 6.5
     *  - Yếu:      < 5.0
     * @return string
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        }

        return "Yếu";
    }

    /**
     * Kiểm tra sinh viên có đạt học bổng hay không.
     * Công thức (tự quy ước): điểm trung bình >= 8.5
     * và không có môn nào dưới 7.0.
     * @return bool
     */
    public function getScholarship(): bool
    {
        $minScore = min($this->scoreHtml, $this->scoreCss, $this->scorePhp);

        return $this->getAverage() >= 8.5 && $minScore >= 7.0;
    }

    /**
     * Hiển thị thông tin sinh viên trên MỘT dòng <tr>...</tr>.
     * Các thẻ <table>, <thead>, <tbody> do trang index2.php tạo.
     * @return void
     */
    public function showInfo(): void
    {
        $scholarship = $this->getScholarship()
            ? "<span class='badge bg-success'>Có</span>"
            : "<span class='badge bg-secondary'>Không</span>";

        $studentId = htmlspecialchars($this->studentId);
        $fullName  = htmlspecialchars($this->fullName);
        $gender    = htmlspecialchars($this->gender);
        $rank      = $this->getRank();

        echo "
            <tr>
                <td>{$studentId}</td>
                <td>{$fullName}</td>
                <td>{$gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$this->getTotalScore()}</td>
                <td>" . number_format($this->getAverage(), 2) . "</td>
                <td>{$rank}</td>
                <td>{$scholarship}</td>
            </tr>
        ";
    }
}
?>