<?php
require_once 'config/config.php';
require_once 'auth.php';
requireAdmin();

$action = $_REQUEST['action'] ?? '';
$id = $_REQUEST['id'] ?? 0;

if ($id == $_SESSION['user_id']) {
    die("Error: You cannot modify your own account permissions.");
}

if ($action === 'update') {
    $role = $_POST['role'];
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $role, $id);
    $stmt->execute();
    header("Location: users.php");
} 
elseif ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: users.php");
}
exit;
?>
