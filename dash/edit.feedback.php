<?php
require_once "../php/auth.php";
require_once "../php/db_conn.php";

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM feedback WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    redirect("feedback.php?error=Record not found");
}
$name = $row['name'];
$email = $row['email'];
$subject = $row['subject'];
$message = $row['message'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        redirect("edit.feedback.php?id=$id&error=All fields are required");
    }
    $stmt = $conn->prepare("UPDATE feedback SET name = ?, email = ?, subject = ?, message = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $subject, $message, $id);
    $stmt->execute();
    redirect("feedback.php?success=Feedback details updated successfully");
}
?>
<link rel="stylesheet" href="../style/add.user.css">
<div class="form">
    <form action="" method="post">
        <?= csrf_field() ?>
        <div class="title">Edit User FeedBack</div>
        <div class="subtitle">Edit User FeedBack Using Admin Dashboard</div>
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
                <input name="subject" class="input" type="text" placeholder=" " value="<?= e($subject) ?>" />
                <div class="cut"></div>
                <label for="subject" class="placeholder">Subject</label>
            </div>
        </div>
        <div class="input-container ic2">
            <div>
                <input name="message" class="input" type="text" placeholder=" " value="<?= e($message) ?>" />
                <div class="cut"></div>
                <label for="message" class="placeholder">Message</label>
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
