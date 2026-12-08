<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_user();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("cart.php?error=Record not found");
}
$product_name = $row['product_name'];
$product_price = $row['product_price'];
$product_qnt = $row['product_qnt'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $qnt = filter_var($_POST['qnt'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
    if ($qnt === false) {
        redirect("edit.cart.php?id=$id&error=Quantity must be a number from 1 to 1000");
    }
    $stmt = $conn->prepare("UPDATE cart SET product_qnt = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $qnt, $id, $_SESSION['id']);
    $stmt->execute();
    redirect("cart.php?success=Cart details updated successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Edit Cart Details</div>
        <div class="subtitle">Change the quantity of this item</div>
        <?php if (isset($_GET['error'])): ?>
            <p class="error subtitle"><?= e($_GET['error']) ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <p class="success subtitle"><?= e($_GET['success']) ?></p>
        <?php endif; ?>
        <div class="input-container ic1">
            <div>
                <input name="name" class="input" type="text" placeholder=" " value="<?= e($product_name) ?>" readonly />
                <div class="cut"></div>
                <label for="name" class="placeholder">Product Name</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="price" class="input" type="text" placeholder=" " value="<?= e($product_price) ?>" readonly />
                <div class="cut cut-short"></div>
                <label for="price" class="placeholder">Price</label>
            </div>
        </div>
        <div>
        <div class="input-container ic2">
            <div>
                <input name="qnt" class="input" type="text" placeholder=" " value="<?= e($product_qnt) ?>" />
                <div class="cut"></div>
                <label for="qnt" class="placeholder">Quantity</label>
            </div>
        </div>
            <button type="submit" class="submit">Submit</button>
        </div>
    </form>
    <div>
        <button class="back" onclick="window.history.back();">Back</button>
    </div>
</div>
