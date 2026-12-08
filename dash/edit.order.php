<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("orders.php?error=Record not found");
}
$product_id = $row['product_id'];
$product_qnt = $row['product_qnt'];
$name = $row['name'];
$address = $row['address'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $qnt = (int) ($_POST['product_qnt'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($qnt < 1 || $name === '' || $address === '') {
        redirect("edit.order.php?id=$id&error=Check the quantity, name and address");
    }
    $stmt = $conn->prepare("UPDATE orders SET product_qnt = ?, name = ?, address = ? WHERE id = ?");
    $stmt->bind_param("issi", $qnt, $name, $address, $id);
    $stmt->execute();
    redirect("orders.php?success=Order details updated successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Edit User's Order</div>
        <div class="subtitle">Edit User's Order Using Admin Dashboard</div>
        <?php if (isset($_GET['error'])): ?>
            <p class="error subtitle"><?= e($_GET['error']) ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <p class="success subtitle"><?= e($_GET['success']) ?></p>
        <?php endif; ?>
        <div class="input-container ic1">
            <div>
                <input name="product_id" class="input" type="text" placeholder=" " value="<?= e($product_id) ?>" readonly />
                <div class="cut"></div>
                <label for="product_id" class="placeholder">Product ID</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="product_qnt" class="input" type="text" placeholder=" " value="<?= e($product_qnt) ?>" />
                <div class="cut"></div>
                <label for="product_qnt" class="placeholder">Product Quantity</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="name" class="input" type="text" placeholder=" " value="<?= e($name) ?>" />
                <div class="cut"></div>
                <label for="name" class="placeholder">Name</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="address" class="input" type="text" placeholder=" " value="<?= e($address) ?>" />
                <div class="cut"></div>
                <label for="address" class="placeholder">Address</label>
            </div>
        </div>
        <div>
            <button type="submit" class="submit">Submit</button>
        </div>
    </form>
    <div>
        <button class="back" onclick="window.history.back();">Back</button>
    </div>
</div>
