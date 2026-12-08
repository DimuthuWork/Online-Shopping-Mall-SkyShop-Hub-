<?php
require_once "auth.php";
require_once "db_conn.php";

require_post();

$back = "../signup.php";
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = trim($_POST['pass'] ?? '');
$r_pass = trim($_POST['r_pass'] ?? '');

if ($name === '' || $email === '' || $pass === '' || $r_pass === '') {
    redirect("$back?error=All fields are required");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect("$back?error=Enter a valid email address");
}
if ($pass !== $r_pass) {
    redirect("$back?error=Passwords do not match");
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
try {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hash);
    $stmt->execute();
} catch (mysqli_sql_exception $ex) {
    // 1062 = duplicate email
    $msg = $ex->getCode() === 1062 ? "That email is already registered" : "Database error";
    redirect("$back?error=" . urlencode($msg));
}

redirect("../login.php?success=Your account has been created successfully. Please Log in.");
