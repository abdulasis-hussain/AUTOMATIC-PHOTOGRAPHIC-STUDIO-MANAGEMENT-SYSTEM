<?php
require '../includes/check_admin_auth.php';
require '../includes/db.php';

// Set headers to force download of CSV file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=feedback_report_' . date('Y-m-d') . '.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Output column headers
fputcsv($output, ['Client Name', 'Feedback', 'Rating', 'Submitted At']);

// Fetch feedback data with client names
$query = "
    SELECT clients.name AS client_name, feedback.feedback, feedback.rating, feedback.submitted_at 
    FROM feedback 
    LEFT JOIN clients ON feedback.client_id = clients.id
    ORDER BY feedback.submitted_at DESC
";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['client_name'],
            $row['feedback'],
            $row['rating'],
            date("Y-m-d H:i:s", strtotime($row['submitted_at']))
        ]);
    }
} else {
    fputcsv($output, ['No feedback records found.']);
}

fclose($output);
exit;
