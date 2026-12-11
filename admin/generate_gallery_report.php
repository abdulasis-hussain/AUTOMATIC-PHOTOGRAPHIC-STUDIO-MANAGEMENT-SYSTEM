<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php'; // Protect the page

// Query to fetch gallery data
$query = "SELECT 
            photos.id, 
            photos.file_path, 
            photos.uploaded_at, 
            sessions.session_date, 
            clients.name AS client_name
          FROM photos 
          INNER JOIN sessions ON photos.session_id = sessions.id
          INNER JOIN booking ON sessions.booking_id = booking.id
          INNER JOIN clients ON booking.client_id = clients.id
          ORDER BY photos.uploaded_at DESC";

$result = $conn->query($query);

// Create a file pointer connected to the output stream
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="gallery_report.csv"');

// Open the PHP output stream
$output = fopen('php://output', 'w');

// Add column headers to the CSV
fputcsv($output, ['ID', 'Client Name', 'Session Date', 'Uploaded At', 'Image Path']);

// Fetch the data and write it to the CSV file
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'], 
            $row['client_name'], 
            $row['session_date'], 
            $row['uploaded_at'], 
            $row['file_path']
        ]);
    }
}

// Close the output stream
fclose($output);
exit();
?>
