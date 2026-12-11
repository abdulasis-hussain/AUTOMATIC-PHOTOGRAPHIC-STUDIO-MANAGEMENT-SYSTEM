<?php
require '../includes/db.php';
session_start();

// Only allow admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if feedback ID is provided
if (!isset($_GET['id'])) {
    die("Feedback ID not provided.");
}

$feedback_id = intval($_GET['id']);

// Prepare and execute deletion securely
$stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
$stmt->bind_param("i", $feedback_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    // Successfully deleted
    $conn->close();
    header("Location: manage_feedback.php?deleted=1");
    exit();
} else {
    // Nothing deleted (possibly invalid ID)
    $conn->close();
    header("Location: manage_feedback.php?error=notfound");
    exit();
}
