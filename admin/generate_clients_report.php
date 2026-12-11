<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php'; // Protect the page

// Fetch clients' data
$query = "SELECT id, name, email, phone, registered_at FROM clients";
$result = $conn->query($query);

// Set CSV headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="clients_report.csv"');

// Open PHP output stream as a file pointer
$output = fopen('php://output', 'w');

// Output the column headers
fputcsv($output, ['ID', 'Full Name', 'Email', 'Phone', 'Registered At']);

// Output each client's data row
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
} else {
    // If no clients found, output a message
    fputcsv($output, ['No clients found']);
}

// Close the file pointer
fclose($output);

$conn->close();
exit();
?>
