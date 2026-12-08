<?php
require_once "php/auth.php";

if (isset($_SESSION['a_id'])) {
    redirect("dash/users.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once "php/db_conn.php";
    require_post();

    $email = trim($_POST['email'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($pass, $row['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['id']);
        $_SESSION['email'] = $row['email'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['a_id'] = $row['id'];
        redirect("dash/users.php?success=Your Log in successful");
    }
    $error = "Incorrect Email or Password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style/loginStyle.css">
</head>
<body>
    <div class="wrapper">
        <form action="" method="post">
            <?= csrf_field() ?>
            <h1>Admin Login</h1>
            <!-- alerts -->
            <?php if(isset($error)) {?>
            <p class="error"><?php echo $error; ?></p>
            <?php } ?>
            <div class="input-box">
                <input type="text" name="email" placeholder="Username" 
                required>
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="pass" placeholder="Password" 
                required>
                <i class='bx bxs-lock-alt' ></i>
            </div>
            <div class="remember-forget">
            </div>
            <button name="submit" type="submit" class="btn">Login</button>
            <div class="register-link">
                <p><a href="login.php">Log as a User</a></p>
            </div>
        </form>
    </div>
</body>
</html>