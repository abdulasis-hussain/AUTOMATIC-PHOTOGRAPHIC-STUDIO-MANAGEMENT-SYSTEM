<?php  
require '../includes/db.php';
require '../includes/check_admin_auth.php';

$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'sessions.session_date DESC';

$allowedSort = [
    'date_asc' => 'sessions.session_date ASC',
    'date_desc' => 'sessions.session_date DESC',
    'client_asc' => 'clients.name ASC',
    'client_desc' => 'clients.name DESC'
];

$orderBy = $allowedSort[$sort] ?? 'sessions.session_date DESC';

$query = "SELECT 
            sessions.id, 
            sessions.session_date,  
            sessions.status, 
            sessions.session_type, 
            clients.name AS client_name,
            booking.date AS booking_date
          FROM sessions 
          INNER JOIN booking ON sessions.booking_id = booking.id
          INNER JOIN clients ON booking.client_id = clients.id
          WHERE clients.name LIKE ? OR sessions.status LIKE ? OR sessions.session_date LIKE ? OR booking.date LIKE ?
          ORDER BY $orderBy";

$stmt = $conn->prepare($query);
$like = "%$search%";
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

// Highlight matched text
function highlight($text, $search) {
    if (!$search) return htmlspecialchars($text);
    return preg_replace("/(" . preg_quote($search, '/') . ")/i", '<mark>$1</mark>', htmlspecialchars($text));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sessions | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
     * { 
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #F2E9E4;
    color: #22223B;
    display: flex;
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
    box-shadow: 0 8px 24px rgba(74, 78, 105, 0.1);
    transition: box-shadow 0.3s ease;
}
section:hover {
    box-shadow: 0 12px 32px rgba(0, 85, 255, 0.3); /* Complementary hover effect */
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

.search-sort {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
    flex-wrap: wrap;
}

.search-sort input,
.search-sort select,
.search-sort button {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.search-sort button {
    background-color: #FF8000; /* Primary */
    color: white;
    border: none;
    transition: background-color 0.3s;
}
.search-sort button:hover {
    background-color: #0055FF; /* Complementary hover */
}

.search-sort form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.report-btn {
    background-color: #FF8000; /* Primary */
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s;
    text-decoration: none;
}
.report-btn:hover {
    background-color: #0055FF; /* Complementary hover */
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
    box-shadow: 0 4px 18px rgba(74, 78, 105, 0.1);
}
thead tr {
    background-color: #FF8000; /* Primary */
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
    background-color: #FFE5CC; /* Light shade of primary for hover */
    transition: background-color 0.25s ease;
    cursor: pointer;
}
tbody tr:last-child td {
    border-bottom: none;
}

.action-buttons a {
    margin-right: 8px;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    color: white;
    transition: background-color 0.3s ease;
}

.view-btn {
    background-color: #FF8000; /* Primary */
}
.view-btn:hover {
    background-color: #0055FF; /* Complementary */
}

.edit-btn {
    background-color: #FFA733; /* Lighter primary */
}
.edit-btn:hover {
    background-color: #0055FF;
}

.delete-btn {
    background-color: #FF4D00; /* Darker primary for delete */
}
.delete-btn:hover {
    background-color: #0055FF;
}

mark {
    background-color: #FFD699; /* Soft highlight from primary */
    padding: 0 2px;
}

@media (max-width: 768px) {
    section {
        padding: 20px;
    }
}

    </style>
</head>
<body>
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <main>
        <header>
            <h1>Manage Sessions</h1>
        </header>

        <section>
            <div class="search-sort">
                <form method="GET">
                    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" aria-label="Search session">
                    <select name="sort" aria-label="Sort by" onchange="this.form.submit()">
                        <option value="date_desc" <?= $sort == 'date_desc' ? 'selected' : '' ?>>Newest First</option>
                        <option value="date_asc" <?= $sort == 'date_asc' ? 'selected' : '' ?>>Oldest First</option>
                        <option value="client_asc" <?= $sort == 'client_asc' ? 'selected' : '' ?>>Client A-Z</option>
                        <option value="client_desc" <?= $sort == 'client_desc' ? 'selected' : '' ?>>Client Z-A</option>
                    </select>
                    <button type="submit">Search</button>
                </form>
                <a href="generate_session_report.php" class="report-btn" aria-label="Generate session report">Generate Report</a>
            </div>

            <div class="table-wrapper">
                <table aria-label="Session Table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Booking Date</th>
                            <th>Session Date</th>
                            <th>Session Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= highlight($row['client_name'], $search) ?></td>
                                    <td><?= highlight($row['booking_date'], $search) ?></td>
                                    <td><?= highlight($row['session_date'], $search) ?></td>
                                    <td><?= highlight($row['session_type'], $search) ?></td>
                                    <td><?= highlight($row['status'], $search) ?></td>
                                    <td class="action-buttons">
                                        <a href="view_session.php?id=<?= $row['id'] ?>" class="view-btn" aria-label="View Session">View</a>
                                        <a href="edit_session.php?id=<?= $row['id'] ?>" class="edit-btn" aria-label="Edit Session">Edit</a>
                                        <a href="delete_session.php?id=<?= $row['id'] ?>" class="delete-btn" aria-label="Delete Session" onclick="return confirm('Are you sure you want to delete this session?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No sessions found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
