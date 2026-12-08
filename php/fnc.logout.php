<?php
require_once "auth.php";

$target = isset($_SESSION['a_id']) ? "../adminlogin.php" : "../login.php";
session_unset();
session_destroy();
redirect($target);
