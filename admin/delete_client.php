<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Client ID not provided.");
}

$client_id = intval($_GET['id']);

// First delete dependent records
$conn->query("DELETE FROM feedback WHERE client_id = $client_id");
$conn->query("DELETE FROM booking WHERE client_id = $client_id");
// Add more deletions if other tables also reference client_id

// Then delete the client
$conn->query("DELETE FROM clients WHERE id = $client_id");

$conn->close();

header("Location: manage_clients.php");
exit();
