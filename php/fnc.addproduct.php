<?php
require_once "auth.php";
require_once "db_conn.php";

require_admin();
require_post();

$back = "../dash/add.product.php";
$name = trim($_POST['name'] ?? '');
$des = trim($_POST['des'] ?? '');
$price = trim($_POST['price'] ?? '');

if ($name === '' || $des === '' || $price === '') {
    redirect("$back?error=All fields are required");
}
if (!is_numeric($price) || $price <= 0) {
    redirect("$back?error=Price must be a number");
}

$imgurl = save_image($_FILES['imgurl'] ?? []);
if ($imgurl === null) {
    redirect("$back?error=Choose a jpg or png image");
}

$stmt = $conn->prepare("INSERT INTO products (imgurl, name, des, price) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $imgurl, $name, $des, $price);
$stmt->execute();

redirect("$back?success=Product added successfully");
