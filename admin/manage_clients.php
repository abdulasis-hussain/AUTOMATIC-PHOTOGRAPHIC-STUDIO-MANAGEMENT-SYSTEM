<?php   
require '../includes/db.php';
require '../includes/check_admin_auth.php'; // Protect the page

// Handle search and sort
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = $_GET['sort'] ?? 'id';

$orderByMap = [
    'id'            => 'id ASC',
    'name'          => 'name ASC',
    'registered_at' => 'registered_at DESC',
];
$orderBy = $orderByMap[$sort] ?? $orderByMap['id'];

$query = "SELECT id, name, email, phone, registered_at FROM clients 
          WHERE name LIKE ? OR email LIKE ? 
          ORDER BY $orderBy";

$stmt = $conn->prepare($query);
$likeSearch = '%' . $search . '%';
$stmt->bind_param('ss', $likeSearch, $likeSearch);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Clients | Galol Photography</title>
    <style>
      /* Reset & Base */ 
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #F2E9E4;
    color: #22223B;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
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
    box-shadow: 0 8px 24px rgba(0, 85, 255, 0.1);
    transition: box-shadow 0.3s ease;
}
section:hover {
    box-shadow: 0 12px 32px rgba(0, 85, 255, 0.15);
}

/* Controls: search, sort, buttons */
.controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
}
.controls form {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    flex-grow: 1;
    max-width: 700px;
}
.controls input[type="text"],
.controls select {
    flex: 1;
    min-width: 180px;
    padding: 12px 18px;
    font-size: 16px;
    border-radius: 8px;
    border: 2px solid #ccc;
    transition: all 0.3s ease;
}
.controls input[type="text"]:focus,
.controls select:focus {
    outline: none;
    border-color: #0055FF;
    box-shadow: 0 0 8px rgba(0, 85, 255, 0.3);
}
.controls button {
    background-color: #FF8000;
    color: #fff;
    border: none;
    padding: 12px 28px;
    font-weight: 700;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(255, 128, 0, 0.2);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    flex-shrink: 0;
}
.controls button:hover {
    background-color: #ff9900;
    box-shadow: 0 6px 16px rgba(255, 128, 0, 0.35);
}

.controls .btn-group {
    display: flex;
    gap: 15px;
    flex-wrap: nowrap;
}
.report-btn {
    background-color: #FF8000;
    color: #fff;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 85, 255, 0.3);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    white-space: nowrap;
}
.report-btn:hover {
    background-color: #0055FF;
    box-shadow: 0 6px 18px rgba(0, 85, 255, 0.5);
}

.add-btn {
    background-color: #FF8000;
    color: #fff;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(255, 128, 0, 0.3);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    white-space: nowrap;
}
.add-btn:hover {
    background-color: #0055FF;
    box-shadow: 0 6px 18px rgba(0, 85, 255, 0.5);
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
    background-color: #FFF4EB;
    transition: background-color 0.25s ease;
    cursor: pointer;
}
tbody tr:last-child td {
    border-bottom: none;
}

/* Actions buttons */
.action-buttons a {
    margin-right: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    color: white;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    transition: background-color 0.3s ease, transform 0.15s ease;
    user-select: none;
}
.action-buttons a:last-child {
    margin-right: 0;
}
.view-btn {
    background-color: #0055FF;
}
.view-btn:hover {
    background-color: #0033aa;
    transform: scale(1.05);
}
.edit-btn {
    background-color: #FF8000;
}
.edit-btn:hover {
    background-color: #ff9900;
    transform: scale(1.05);
}
.delete-btn {
    background-color: #FFA366;
    color: #22223B;
}
.delete-btn:hover {
    background-color: #FFBF99;
    color: #22223B;
    transform: scale(1.05);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    main {
        padding: 20px;
    }
    section {
        padding: 25px 20px;
    }
    .controls form {
        flex-direction: column;
    }
    .controls input[type="text"],
    .controls select,
    .controls button {
        width: 100%;
    }
    .controls .btn-group {
        justify-content: flex-start;
        width: 100%;
    }
    table {
        min-width: unset;
        font-size: 14px;
    }
    th, td {
        padding: 12px 10px;
    }
    .action-buttons a {
        padding: 8px 12px;
        font-size: 13px;
    }
}


    </style>
</head>
<body>
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

 <header>
        <h1>Manage Clients</h1>
    </header>


<main>
   
    <section>
        <div class="controls">
            <form method="GET" role="search" aria-label="Search clients">
                <input type="text" name="search" placeholder="Search clients by name or email..." value="<?= htmlspecialchars($search) ?>" autocomplete="off" />
                <select name="sort" aria-label="Sort clients" onchange="this.form.submit()">
                    <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>Sort by ID</option>
                    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Sort by Name</option>
                    <option value="registered_at" <?= $sort === 'registered_at' ? 'selected' : '' ?>>Sort by Registration Date</option>
                </select>
                <button type="submit" aria-label="Apply search and sort">Search</button>
            </form>

            <div class="btn-group">
                <a href="add_client.php" class="add-btn" aria-label="Add new client">+ Add Client</a>
                <a href="generate_clients_report.php" class="report-btn" aria-label="Generate clients report">Generate Report</a>
            </div>
        </div>

        <div class="table-wrapper" role="region" aria-live="polite" aria-label="Clients list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= date('M d, Y', strtotime($row['registered_at'])) ?></td>
                    <td class="action-buttons">
                        <a href="view_client.php?id=<?= $row['id'] ?>" class="view-btn" aria-label="View client <?= htmlspecialchars($row['name']) ?>">View</a>
                        <a href="edit_client.php?id=<?= $row['id'] ?>" class="edit-btn" aria-label="Edit client <?= htmlspecialchars($row['name']) ?>">Edit</a>
                        <a href="delete_client.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars(addslashes($row['name'])) ?>?');" class="delete-btn" aria-label="Delete client <?= htmlspecialchars($row['name']) ?>">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center; padding: 30px 0; color: #888;">No clients found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
</body>
</html>
