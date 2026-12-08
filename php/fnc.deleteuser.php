<?php
require_once "auth.php";
require_once "db_conn.php";

require_admin();
require_post();

$id = (int) ($_POST['delete'] ?? 0);
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

redirect("../dash/users.php?success=Deletion successful");
