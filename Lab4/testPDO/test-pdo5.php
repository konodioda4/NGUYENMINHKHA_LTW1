<?php
$server = "localhost\\SQLEXPRESS";  // hoặc "localhost,1433"
$database = "StudentDB";            // tạo trước: CREATE DATABASE StudentDB;
$username = null;                   // null = Windows Authentication
$password = null;                   // SQL Authentication thì điền "sa" và mật khẩu
$conn = null;
try {
    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}
