<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_user();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("shop.php?error=Product not found");
}
$name = $row['name'];
$price = $row['price'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_post();
    $uname = trim($_POST['uname'] ?? '');
    $uaddress = trim($_POST['uaddress'] ?? '');

    if ($uname === '' || $uaddress === '') {
        redirect("buynow.php?id=$id&error=Missing required fields");
    }

    $product_qnt = 1; // Set product quantity to 1
    $stmt = $conn->prepare("INSERT INTO orders (product_id, product_qnt, name, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id, $product_qnt, $uname, $uaddress);
    $stmt->execute();
    redirect("shop.php?success=Order Placed successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Checkout Page</div>
        <div class="subtitle">You choose the <?= e($name) ?> product.</div> <!-- Display product name -->
        <div class="subtitle">Price: $ <?= e($price) ?></div> <!-- Display product price -->
        <?php if (isset($_GET['error'])): ?>
            <p class="error subtitle"><?= e($_GET['error']) ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <p class="success subtitle"><?= e($_GET['success']) ?></p>
        <?php endif; ?>
        <div class="input-container ic1">
            <div>
                <input name="uname" class="input" type="text" placeholder=" " required />
                <div class="cut"></div>
                <label for="uname" class="placeholder">Your Name</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="uaddress" class="input" type="text" placeholder=" " required />
                <div class="cut"></div>
                <label for="uaddress" class="placeholder">Address</label>
            </div>
        </div>
        <div>
            <button type="submit" class="submit">Place an Order</button>
        </div>
    </form>
    <div>
        <button class="back" onclick="window.history.back();">Back</button>
    </div>
</div>
