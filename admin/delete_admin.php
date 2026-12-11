<?php 
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "Admin ID not provided.";
    header("Location: manage_users.php");
    exit();
}

$admin_id = intval($_GET['id']);

// Prevent deleting the currently logged-in admin
if ($admin_id == $_SESSION['admin_id']) {
    $_SESSION['error_message'] = "You cannot delete your own account.";
    header("Location: manage_users.php");
    exit();
}

// Delete the admin user safely
// It's better to use prepared statements to prevent SQL injection,
// but since $admin_id is int-casted, it's safe here for simplicity.

if ($conn->query("DELETE FROM admins WHERE id = $admin_id")) {
    $_SESSION['success_message'] = "Admin deleted successfully.";
} else {
    $_SESSION['error_message'] = "Failed to delete admin. Please try again.";
}

$conn->close();

header("Location: manage_users.php");
exit();
