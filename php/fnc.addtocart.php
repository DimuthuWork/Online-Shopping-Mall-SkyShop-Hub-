<?php
require_once "auth.php";
require_once "db_conn.php";

require_user();
require_post();

$product_id = (int) ($_POST['add_to_cart'] ?? 0);

// Add the product, or increase the quantity if it is already in this user's cart
$stmt = $conn->prepare(
    "INSERT INTO cart (user_id, product_id, product_name, product_price, product_qnt)
     SELECT ?, id, name, price, 1 FROM products WHERE id = ?
     ON DUPLICATE KEY UPDATE product_qnt = product_qnt + 1"
);
$stmt->bind_param("ii", $_SESSION['id'], $product_id);
$stmt->execute();

if ($stmt->affected_rows < 1) {
    redirect("../main/shop.php?error=Product not found");
}
redirect("../main/cart.php?success=Item Added successfully");
