<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php';

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=sessions_report.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Output CSV column headings
fputcsv($output, ['Session ID', 'Client Name', 'Booking Date', 'Session Date', 'Status']);

// Fetch session data
$query = "SELECT 
            sessions.id, 
            clients.name AS client_name, 
            booking.date AS booking_date, 
            sessions.session_date, 
            sessions.status 
          FROM sessions 
          INNER JOIN booking ON sessions.booking_id = booking.id 
          INNER JOIN clients ON booking.client_id = clients.id 
          ORDER BY sessions.session_date DESC";

$result = $conn->query($query);

// Write rows to CSV
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['client_name'],
            $row['booking_date'],
            $row['session_date'],
            $row['status']
        ]);
    }
} else {
    fputcsv($output, ['No records found']);
}

// Close output stream
fclose($output);
exit;
?>
