<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

public function getAll(): array
{
$sql = "SELECT * FROM students ORDER BY id DESC";
$stmt = $this->conn->query($sql);
$students = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
$student = new Student(
$row["studentcode"],
$row["fullname"],
$row["phone"],
$row["gender"]
);
$student->id = (int)$row["id"];
$student->createdAt = $row["created_at"];
$students[] = $student;
}
return $students;
}
}
?>