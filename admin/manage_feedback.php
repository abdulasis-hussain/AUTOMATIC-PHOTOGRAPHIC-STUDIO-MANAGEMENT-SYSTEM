<?php
require '../includes/check_admin_auth.php';
require '../includes/db.php';

// Handle filter and sort
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'submitted_at_desc';
$orderBy = match ($sort) {
    'rating_asc' => 'feedback.rating ASC',
    'rating_desc' => 'feedback.rating DESC',
    'submitted_at_asc' => 'feedback.submitted_at ASC',
    default => 'feedback.submitted_at DESC',
};

$query = "
    SELECT feedback.id, feedback.client_id, feedback.feedback, feedback.rating, feedback.submitted_at, clients.name AS client_name 
    FROM feedback 
    INNER JOIN clients ON feedback.client_id = clients.id
    WHERE clients.name LIKE ? OR feedback.feedback LIKE ?
    ORDER BY $orderBy
";
$stmt = $conn->prepare($query);
$likeSearch = "%$search%";
$stmt->bind_param('ss', $likeSearch, $likeSearch);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Feedback | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
   :root { 
    --primary: #FF8000;          /* 🔸 Primary color for headers, buttons */
    --secondary: #0055FF;        /* 🔹 Complementary color for hover effects, accents */
    --background: #FFF6F0;       /* Softened background tone */
    --white: #ffffff;
    --accent: #FF8000;           /* Using primary as accent for consistency */
    --shadow: rgba(0, 0, 0, 0.08);
}

* {
    margin: 0; padding: 0; box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: var(--background);
    color: #333;
    display: flex; min-height: 100vh;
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
    background: var(--white);
    border-radius: 16px;
    padding: 35px 40px;
    box-shadow: 0 8px 24px var(--shadow);
    transition: box-shadow 0.3s ease;
}
section:hover {
    box-shadow: 0 12px 32px rgba(0, 85, 255, 0.15); /* slight blue tint */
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

.controls {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    align-items: center;
}

.controls form {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

input[type="text"], select {
    padding: 0.6rem 1rem;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button {
    padding: 0.6rem 1.2rem;
    border: none;
    border-radius: 8px;
    background-color: var(--primary); /* 🔸 */
    color: white;
    cursor: pointer;
    transition: background 0.3s ease;
    box-shadow: 0 2px 6px var(--shadow);
}

button:hover {
    background-color: var(--secondary); /* 🔹 */
}

.btn-report {
    padding: 8px 12px;
    font-size: 14px;
    border: none;
    border-radius: 8px;
    background-color: var(--primary);  /* 🔸 */
    color: #fff;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-report:hover {
    background-color: var(--secondary); /* 🔹 */
}

.table-wrapper {
    overflow-x: auto;
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 6px 16px var(--shadow);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    padding: 1rem;
    border-bottom: 1px solid #eee;
}

th {
    background: var(--primary); /* 🔸 */
    color: var(--white);
    text-align: left;
}

tr:hover {
    background: #FFF0E5; /* soft highlight with orange tint */
}

.rating {
    color: #FFD700;
}

.empty-stars {
    color: #ccc;
}

.no-feedback {
    text-align: center;
    padding: 2rem;
    color: #666;
}

.btn-action {
    padding: 6px 10px;
    margin-right: 5px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 0.85rem;
    transition: background 0.3s ease;
}

.btn-view {
    background-color: var(--primary); /* 🔸 */
}
.btn-view:hover {
    background-color: var(--secondary); /* 🔹 */
}

.btn-delete {
    background-color: #dc3545;
}
.btn-delete:hover {
    background-color: #a71d2a;
}

@media (max-width: 768px) {
    input, select, button {
        flex: 1 1 100%;
    }
}


    </style>
    <script>
        function exportTable(type) {
            let table = document.querySelector("table").outerHTML;
            let data = encodeURIComponent(table);
            let win = window.open(`export_feedback.php?type=${type}&data=${data}`, '_blank');
            win.focus();
        }
    </script>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>
<main>
    <?php include '../includes/admin_header.php'; ?>

    

    <header><h1>Client Feedback</h1></header>
 <section class="table-wrapper">
    <div class="controls">
        <form method="GET">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search feedback or client...">
            <select name="sort" onchange="this.form.submit()">
                <option value="submitted_at_desc" <?= $sort === 'submitted_at_desc' ? 'selected' : '' ?>>Newest First</option>
                <option value="submitted_at_asc" <?= $sort === 'submitted_at_asc' ? 'selected' : '' ?>>Oldest First</option>
                <option value="rating_desc" <?= $sort === 'rating_desc' ? 'selected' : '' ?>>Highest Rating</option>
                <option value="rating_asc" <?= $sort === 'rating_asc' ? 'selected' : '' ?>>Lowest Rating</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <div>
             <a href="generate_feedback_report.php" class="btn-report" aria-label="Generate feedback report">Generate Report</a>
        </div>
    </div>

   
        <table>
            <thead>
            <tr>
                <th>Client</th>
                <th>Feedback</th>
                <th>Rating</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): ?>
               <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['client_name']) ?></td>
        <td><?= htmlspecialchars($row['feedback']) ?></td>
        <td class="rating">
            <?= str_repeat('★', $row['rating']) ?>
            <span class="empty-stars"><?= str_repeat('☆', 5 - $row['rating']) ?></span>
        </td>
        <td><?= date("F j, Y, g:i a", strtotime($row['submitted_at'])) ?></td>
        <td>
            <a href="view_feedback.php?id=<?= $row['id'] ?>" class="btn-action btn-view">View</a>
            <a href="delete_feedback.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</a>
        </td>
    </tr>
<?php endwhile; ?>

            <?php else: ?>
                <tr><td colspan="4" class="no-feedback">No feedback found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

    </section>
</main>
</body>
</html>
