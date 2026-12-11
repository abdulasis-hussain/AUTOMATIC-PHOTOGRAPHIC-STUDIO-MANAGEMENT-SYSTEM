<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No session ID specified.";
    exit();
}

$id = intval($_GET['id']);

// First delete related photos
$deletePhotos = $conn->prepare("DELETE FROM photos WHERE session_id = ?");
$deletePhotos->bind_param("i", $id);
$deletePhotos->execute();

// Then delete the session
$deleteSession = $conn->prepare("DELETE FROM sessions WHERE id = ?");
$deleteSession->bind_param("i", $id);
$deleteSession->execute();

header("Location: manage_sessions.php");
exit();
?>
