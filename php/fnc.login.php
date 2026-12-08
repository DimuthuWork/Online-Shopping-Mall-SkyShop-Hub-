<?php
require_once "auth.php";
require_once "db_conn.php";

require_post();

$email = trim($_POST['email'] ?? '');
$pass = trim($_POST['pass'] ?? '');

if ($email === '' || $pass === '') {
    redirect("../login.php?error=Email and password are required");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

// Accounts created before this change stored the password through htmlspecialchars()
if (!$row || !(password_verify($pass, $row['password']) || password_verify(htmlspecialchars(stripslashes($pass)), $row['password']))) {
    redirect("../login.php?error=Incorrect Username or Password");
}

session_regenerate_id(true);
unset($_SESSION['a_id']);
$_SESSION['email'] = $row['email'];
$_SESSION['name'] = $row['name'];
$_SESSION['id'] = $row['id'];
redirect("../main/shop.php?success=Your Log in successful");
