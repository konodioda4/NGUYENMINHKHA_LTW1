<?php require __DIR__ ."/includes/header.php";?>
<main>
    <h2>Welcome to my website</h2>
</main>
<?php require __DIR__ ."/functions/common.php";?>
<?php $products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15","quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14","quantity" => 8,  "price" => 17200000]
];

$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331","quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87","quantity" => 20, "price" => 690000]
];?>
<main class="container my-5">
    <section class="mb-5 s1">
        <?php showProductTable($products_C1, "Danh sách Laptop (Loại C1)"); ?>
    </section>
    <section class="mb-5 s2 ">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính (Loại C2)", "VNĐ", 2); ?>
    </section>
    <section class="hero mb-5 ">
        <h2> </h2>
        <p>
             
        </p>
    </section>
</main>
<?php require_once __DIR__."/form-get.php" ;?>
<?php require_once __DIR__."/form-post.php" ;?>
<?php require_once __DIR__."/search-student.php" ;?>
<?php require_once __DIR__ ."/includes/footer.php";?>