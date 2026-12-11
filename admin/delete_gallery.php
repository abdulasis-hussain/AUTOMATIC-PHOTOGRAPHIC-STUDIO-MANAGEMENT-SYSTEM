<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No image ID provided.";
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT file_path FROM photos WHERE id = $id";
$result = $conn->query($query);
$photo = $result->fetch_assoc();

if ($photo) {
    // Delete file from server
    $file = '../' . $photo['file_path'];
    if (file_exists($file)) {
        unlink($file);
    }

    // Delete from DB
    $delete = "DELETE FROM photos WHERE id = $id";
    if ($conn->query($delete)) {
        header("Location: manage_gallery.php");
        exit();
    } else {
        echo "Error deleting record.";
    }
} else {
    echo "Image not found.";
}
?>
