<?php  
require '../includes/db.php';
require '../includes/check_admin_auth.php';



// Handle search filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sortChoice = $_GET['sort'] ?? 'newest';
$sortDir = ($sortChoice === 'oldest') ? 'ASC' : 'DESC';

// Build query
$sql = "SELECT booking.id, clients.name AS client_name, booking.date, booking.time, booking.session_type, booking.status 
        FROM booking 
        INNER JOIN clients ON booking.client_id = clients.id";

if (!empty($search)) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " WHERE clients.name LIKE '%$search_escaped%' OR booking.session_type LIKE '%$search_escaped%'";
}

$sql .= " ORDER BY booking.date $sortDir, booking.time $sortDir, booking.id $sortDir";

$result = $conn->query($sql);

// Create CSV
if ($result->num_rows > 0) {
    // Output headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="bookings_report.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add CSV column headers
    fputcsv($output, ['ID', 'Client Name', 'Date', 'Time', 'Session Type', 'Status']);
    
    // Fetch each row and write to CSV
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['client_name'],
            $row['date'],
            $row['time'],
            $row['session_type'],
            ucfirst($row['status']) // Capitalize the status
        ]);
    }
    
    fclose($output);
    exit;
} else {
    echo "No bookings found for the report.";
}
?>
