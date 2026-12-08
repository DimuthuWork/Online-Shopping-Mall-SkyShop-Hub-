<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_user();

$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (!$items) {
    redirect("cart.php?error=Your cart is empty");
}

$totalBalance = 0; // Initialize total balance variable
$totalQuantity = 0; // Initialize total quantity variable
foreach ($items as $row) {
    $totalBalance += $row['product_price'] * $row['product_qnt'];
    $totalQuantity += $row['product_qnt'];
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_post();
    $uname = trim($_POST['uname'] ?? '');
    $uaddress = trim($_POST['uaddress'] ?? '');

    if ($uname === '' || $uaddress === '') {
        redirect("checkout.php?error=Missing required fields");
    }

    // Move every cart item into orders (all or nothing)
    $conn->begin_transaction();
    $stmt = $conn->prepare("INSERT INTO orders (product_id, product_qnt, name, address) VALUES (?, ?, ?, ?)");
    foreach ($items as $row) {
        $stmt->bind_param("iiss", $row['product_id'], $row['product_qnt'], $uname, $uaddress);
        $stmt->execute();
    }
    $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear->bind_param("i", $_SESSION['id']);
    $clear->execute();
    $conn->commit();

    redirect("cart.php?success=Order Placed successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Checkout Page</div>
        <div class="subtitle">All Items in the Cart </div>
        <div class="subtitle">Total Quantity: <?= $totalQuantity ?></div> <!-- Display total quantity -->
        <div class="subtitle">Your Total Balance is: $ <?= $totalBalance ?></div> <!-- Display total balance -->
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
