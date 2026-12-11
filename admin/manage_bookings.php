<?php   
require '../includes/db.php';
require '../includes/check_admin_auth.php';

// Handle search and sort
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sortChoice = $_GET['sort'] ?? 'newest';
$sortDir = ($sortChoice === 'oldest') ? 'ASC' : 'DESC';
$arrow = $sortDir === 'DESC' ? '↑' : '↓';

// Build query
$sql = "SELECT booking.id, clients.name AS client_name, booking.date, booking.time, booking.session_type, booking.status, booking.payment_status 
        FROM booking 
        INNER JOIN clients ON booking.client_id = clients.id";

if (!empty($search)) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " WHERE clients.name LIKE '%$search_escaped%' OR booking.session_type LIKE '%$search_escaped%'";
}

$sql .= " ORDER BY booking.date $sortDir, booking.time $sortDir, booking.id $sortDir";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Bookings | Galol Photography</title>
    <link rel="stylesheet" href="admin_styles.css"> <!-- You may externalize CSS if needed -->
    <style>
       * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fff8f2;
    color: #22223B;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Main content */
main {
    flex-grow: 1;
    padding: 40px 50px;
    max-width: 1300px;
    margin: 0 auto;
    width: 100%;
}
section {
    background: white;
    border-radius: 16px;
    padding: 35px 40px;
    box-shadow: 0 8px 24px rgba(255, 128, 0, 0.1);
    transition: box-shadow 0.3s ease;
}
section:hover {
    box-shadow: 0 12px 32px rgba(255, 128, 0, 0.2);
}

/* Header */
header {
    background-color: #FF8000; /* Primary color */
    padding: 30px 50px;
    box-shadow: 0 4px 8px rgba(0, 85, 255, 0.15); /* Complementary color shadow */
    border-bottom: 2px solid #cc6600; /* Darker primary */
    user-select: none;
}

header h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #22223B; /* Dark text */
    letter-spacing: 1.2px;
}
/* Search & controls */
form.search-sort {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 32px;
    align-items: center;
}
form.search-sort input[type="text"],
form.search-sort select {
    flex: 1 1 200px;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1.5px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}
form.search-sort input[type="text"]:focus,
form.search-sort select:focus {
    outline: none;
    border-color: #0055FF;
    box-shadow: 0 0 8px rgba(0, 85, 255, 0.3);
}
form.search-sort button {
    background-color: #FF8000;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    flex-shrink: 0;
}
form.search-sort button:hover {
    background-color: #cc6600;
}
.report-btn {
    margin-left: auto;
    background-color: #FF8000;
    color: white;
    text-decoration: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(255, 128, 0, 0.3);
}
.report-btn:hover {
    background-color: #cc6600;
    box-shadow: 0 6px 12px rgba(255, 128, 0, 0.5);
}
.add-btn {
    margin-left: auto;
    background-color: #FF8000;
    color: white;
    text-decoration: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(255, 128, 0, 0.3);
}
.add-btn:hover {
    background-color: #cc6600;
    box-shadow: 0 6px 12px rgba(255, 128, 0, 0.5);
}

/* Responsive table wrapper */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border-radius: 16px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

/* Table */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 700px;
    background-color: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(0, 85, 255, 0.1);
}
thead tr {
    background-color: #FF8000;
    color: #fff;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 14px;
    letter-spacing: 0.05em;
    user-select: none;
}
th, td {
    padding: 18px 22px;
    border-bottom: 1px solid #eee;
    font-size: 16px;
    color: #22223B;
    vertical-align: middle;
}
tbody tr:hover {
    background-color: #fff2e6;
    transition: background-color 0.25s ease;
    cursor: pointer;
}
tbody tr:last-child td {
    border-bottom: none;
}

/* Status badges */
.badge {
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
    text-align: center;
    min-width: 80px;
    user-select: none;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.badge-accepted {
    background-color: #FF8000;
    color: #fff;
    box-shadow: 0 4px 10px rgba(255, 128, 0, 0.3);
}
.badge-rejected {
    background-color: #dc3545;
    color: #fff;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
}
.badge-pending {
    background-color: #0055FF;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0, 85, 255, 0.3);
}

/* Action buttons */
.action-buttons a {
    margin-right: 12px;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    color: white;
    text-decoration: none;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.15s ease;
    user-select: none;
    display: inline-block;
}
.action-buttons a:last-child {
    margin-right: 0;
}
.view-btn {
    background-color: #0055FF;
}
.view-btn:hover {
    background-color: #003fcc;
    box-shadow: 0 6px 14px rgba(0, 63, 204, 0.4);
    transform: translateY(-2px);
}
.accept-btn {
    background-color: #FF8000;
}
.accept-btn:hover {
    background-color: #cc6600;
    box-shadow: 0 6px 14px rgba(255, 128, 0, 0.5);
    transform: translateY(-2px);
}
.reject-btn {
    background-color: #dc3545;
}
.reject-btn:hover {
    background-color: #b02a37;
    box-shadow: 0 6px 14px rgba(176,42,55,0.5);
    transform: translateY(-2px);
}
.delete-btn {
    background-color: #6c757d;
}
.delete-btn:hover {
    background-color: #5a6268;
    box-shadow: 0 6px 14px rgba(90,98,104,0.4);
    transform: translateY(-2px);
}

/* Success message */
.success-msg {
    background-color: #e6fff2;
    color: #006633;
    padding: 16px 24px;
    border-radius: 12px;
    margin-bottom: 30px;
    border: 1.5px solid #a3e6cb;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 4px 8px rgba(37, 158, 54, 0.15);
    user-select: none;
}

/* Screen-reader only */
.sr-only {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0,0,0,0) !important;
    border: 0 !important;
}

/* Responsive */
@media (max-width: 900px) {
    main {
        padding: 24px 20px;
    }
    form.search-sort {
        flex-direction: column;
        align-items: stretch;
    }
    form.search-sort button,
    .report-btn {
        width: 100%;
        margin-left: 0;
    }
    .action-buttons a {
        margin-bottom: 8px;
        margin-right: 0;
        display: inline-block;
        width: 100%;
        text-align: center;
    }
    tbody td {
        font-size: 0.9rem;
        padding: 12px 10px;
    }
}
.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
.action-btn {
    padding: 6px 10px;
    font-size: 0.875rem;
    border-radius: 6px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}
.view-btn { background-color: #0055FF; color: #fff; }
.accept-btn { background-color: #FF8000; color: #fff; }
.reject-btn { background-color: #FFD166; color: #000; }
.delete-btn { background-color: #dc3545; color: #fff; }

.action-btn:hover {
    opacity: 0.9;
}
.badge-paid {
    background-color: #28a745; /* Green */
    color: #fff;
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
}
.badge-failed {
    background-color: #dc3545; /* Red */
    color: #fff;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
}
.badge-refunded {
    background-color: #6c757d; /* Gray */
    color: #fff;
    box-shadow: 0 4px 10px rgba(108, 117, 125, 0.3);
}

    </style>
</head>
<body>
        <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>


<main>
    <header>
    <h1>Manage Bookings</h1>
</header>
    <section>
        <!-- Search and Sort -->
        <form method="GET" class="search-sort">
            <input type="text" name="search" placeholder="Search by client or session" value="<?= htmlspecialchars($search) ?>">
            <select name="sort" onchange="this.form.submit()">
                <option value="newest" <?= $sortChoice === 'newest' ? 'selected' : '' ?>>Newest First</option>
                <option value="oldest" <?= $sortChoice === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
            </select>
            <button type="submit">Search <?= $arrow ?></button>
            <a href="generate_booking_report.php" class="report-btn">Export Report</a>
        </form>

        <!-- Bookings Table -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>Session Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Payment Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['client_name']) ?></td>
                                <td><?= htmlspecialchars($row['session_type']) ?></td>
                                <td><?= htmlspecialchars($row['date']) ?></td>
                                <td><?= htmlspecialchars($row['time']) ?></td>
                                <td>
                                    <?php
                                        $status = strtolower($row['status']);
                                        $badgeClass = match($status) {
                                            'accepted' => 'badge badge-accepted',
                                            'rejected' => 'badge badge-rejected',
                                            default => 'badge badge-pending',
                                        };
                                        echo "<span class=\"$badgeClass\">" . ucfirst($status) . "</span>";
                                    ?>
                                </td>
                                 <td>
                                   <span class="badge badge-<?= strtolower($row['payment_status']) ?>">
                                 <?= ucfirst($row['payment_status']) ?>
                                  </span>
                                 </td>
                                <td class="action-buttons">
                                    <a href="view_booking.php?id=<?= $row['id'] ?>" class="view-btn">View</a>
                                    <a href="accept_booking.php?id=<?= $row['id'] ?>" class="accept-btn">Accept</a>
                                    <a href="reject_booking.php?id=<?= $row['id'] ?>" class="reject-btn">Reject</a>
                                    <a href="delete_booking.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 20px;">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
