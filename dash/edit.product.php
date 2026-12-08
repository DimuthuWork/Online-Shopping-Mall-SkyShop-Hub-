<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("products.php?error=Record not found");
}
$name = $row['name'];
$des = $row['des'];
$price = $row['price'];
$imgurl = $row['imgurl'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $name = trim($_POST['name'] ?? '');
    $des = trim($_POST['des'] ?? '');
    $price = trim($_POST['price'] ?? '');
    if ($name === '' || $des === '' || !is_numeric($price) || $price <= 0) {
        redirect("edit.product.php?id=$id&error=Enter a name, description and valid price");
    }

    // Keep the old image unless a new one was chosen
    if (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $imgurl = save_image($_FILES['image']);
        if ($imgurl === null) {
            redirect("edit.product.php?id=$id&error=Image must be a jpg or png file");
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name = ?, des = ?, price = ?, imgurl = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $des, $price, $imgurl, $id);
    $stmt->execute();
    redirect("products.php?success=Product updated successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="title">Edit Products Details</div>
        <div class="subtitle">Edit Products Details Using Admin Dashboard</div>
        <?php if (isset($_GET['error'])): ?>
            <p class="error subtitle"><?= e($_GET['error']) ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <p class="success subtitle"><?= e($_GET['success']) ?></p>
        <?php endif; ?>
        <div class="input-container ic1">
            <div>
                <input name="name" class="input" type="text" placeholder=" " value="<?= e($name) ?>" />
                <div class="cut"></div>
                <label for="name" class="placeholder">Name</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="des" class="input" type="text" placeholder=" " value="<?= e($des) ?>"/>
                <div class="cut"></div>
                <label for="description" class="placeholder">Description</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="price" class="input" type="text" placeholder=" " value="<?= e($price) ?>"/>
                <div class="cut cut-short"></div>
                <label for="price" class="placeholder">Price(USD)</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="image" id="file-upload" accept=".jpg, .jpeg, .png" class="input" type="file" placeholder=" " />
                <div class="cut cut-short"></div>
                <label for="image" class="placeholder">Image</label>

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
