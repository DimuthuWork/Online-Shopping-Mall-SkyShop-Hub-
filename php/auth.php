<?php
// Shared helpers: session, login checks, output escaping, CSRF protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: " . $url);
    exit();
}

function require_user()
{
    if (!isset($_SESSION['id'])) {
        redirect("../login.php");
    }
}

function require_admin()
{
    if (!isset($_SESSION['a_id'])) {
        redirect("../adminlogin.php");
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

// Call before changing any data
function require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit("Invalid request. Go back, refresh the page and try again.");
    }
}

// Returns the new file name, or null if the upload is not a valid jpg/png
function save_image($file)
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $info = @getimagesize($file['tmp_name']);
    if (!in_array($ext, ['jpg', 'jpeg', 'png'], true) || !$info
        || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
        return null;
    }
    $name = uniqid() . "." . $ext;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../img/' . $name) ? $name : null;
}
