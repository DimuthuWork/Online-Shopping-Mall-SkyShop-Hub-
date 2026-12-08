<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("users.php?error=Record not found");
}
$name = $row['name'];
$email = $row['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect("edit.user.php?id=$id&error=Enter a name and a valid email");
    }
    // Empty password field means: keep the current password
    $hash = $pass === '' ? $row['password'] : password_hash($pass, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $hash, $id);
        $stmt->execute();
    } catch (mysqli_sql_exception $ex) {
        redirect("edit.user.php?id=$id&error=That email is already used");
    }
    redirect("users.php?success=User details updated successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Edit User Details</div>
        <div class="subtitle">Edit User Details Using Admin Dashboard</div>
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
                <input name="email" class="input" type="text" placeholder=" " value="<?= e($email) ?>" />
                <div class="cut"></div>
                <label for="email" class="placeholder">Email</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="password" class="input" type="password" placeholder=" " />
                <div class="cut cut-short"></div>
                <label for="password" class="placeholder">New Password (blank = keep)</label>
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
