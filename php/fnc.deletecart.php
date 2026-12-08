<?php
require_once "auth.php";
require_once "db_conn.php";

require_user();
require_post();

$id = (int) ($_POST['delete'] ?? 0);
$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['id']);
$stmt->execute();

redirect("../main/cart.php?success=Deletion successful");
