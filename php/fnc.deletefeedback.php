<?php
require_once "auth.php";
require_once "db_conn.php";

require_admin();
require_post();

$id = (int) ($_POST['delete'] ?? 0);
$stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

redirect("../dash/feedback.php?success=Deletion successful");
