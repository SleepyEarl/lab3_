<?php
require_once 'config/config.php';
require_once 'auth.php';
requireAdmin();

// 1. Get the ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Security Check: Prevent admins from deleting themselves
if ($id === (int)$_SESSION['user_id']) {
    die("Error: You cannot delete your own account.");
}

// 3. Perform Deletion
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: users.php?message=User+deleted+successfully");
    } else {
        header("Location: users.php?error=Failed+to+delete+user");
    }
    $stmt->close();
} else {
    header("Location: users.php");
}
exit;
?>
