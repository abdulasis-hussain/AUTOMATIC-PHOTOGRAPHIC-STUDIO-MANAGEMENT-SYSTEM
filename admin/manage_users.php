<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php'; // Protect the page

// Optional: get search and sort parameters from GET
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';

// Allowed sort columns to prevent SQL injection
$allowedSort = ['id', 'username'];
if (!in_array($sort, $allowedSort)) {
    $sort = 'id';
}

// Build SQL query
$sql = "SELECT id, username, phone, registered_at FROM admins";


if ($search !== '') {
    $sql .= " WHERE username LIKE '%$search%'";
}

$sql .= " ORDER BY $sort ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Admins | Galol Photography</title>
  <style>
  /* Reset & Base */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #F2E9E4; /* Keep the light background */
    color: #22223B; /* Dark text */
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

/* Flash Messages */
.flash-message {
    max-width: 1300px;
    margin: 20px auto;
    padding: 15px 24px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0, 85, 255, 0.12); /* Complementary color shadow */
    font-weight: 600;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    animation: fade-in 0.4s ease-out;
    user-select: none;
}

.flash-message.error {
    background-color: #fef1ec; /* Light tint of primary */
    border: 2px solid #ffb366; /* Soft primary */
    color: #cc4d00; /* Dark primary */
}

.flash-message.success {
    background-color: #e1f0ff; /* Light tint of complementary */
    border: 2px solid #6699ff; /* Soft complementary */
    color: #003d99; /* Dark complementary */
}

.flash-message svg {
    width: 24px;
    height: 24px;
    margin-right: 12px;
    flex-shrink: 0;
    color: inherit;
}

.flash-message-content {
    flex-grow: 1;
}

.flash-close-btn {
    cursor: pointer;
    font-size: 24px;
    font-weight: 700;
    color: #666;
    margin-left: 16px;
    line-height: 1;
    border: none;
    background: transparent;
    transition: color 0.3s ease;
}

.flash-close-btn:hover {
    color: #22223B;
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
    box-shadow: 0 8px 24px rgba(0, 85, 255, 0.1); /* Complementary color shadow */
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
    border-color: #0055FF; /* Complementary */
    box-shadow: 0 0 8px rgba(0, 85, 255, 0.3);
}

.controls button {
    background-color: #FF8000; /* Primary */
    color: #fff;
    border: none;
    padding: 12px 28px;
    font-weight: 700;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(255, 128, 0, 0.3);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    flex-shrink: 0;
}

.controls button:hover {
    background-color: #0055FF; /* Complementary */
    box-shadow: 0 6px 16px rgba(0, 85, 255, 0.35);
}

/* Button groups */
.controls .btn-group {
    display: flex;
    gap: 15px;
    flex-wrap: nowrap;
}



/* Add button */
.add-btn {
    background-color: #FF8000;
    color: #F2E9E4;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(34, 34, 59, 0.3);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    white-space: nowrap;
}

.add-btn:hover {
    background-color: #0055FF; /* Complementary */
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
    text-align: center;
}

tbody tr:hover {
    background-color: #F2E9E4;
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
    background-color: #0055FF; /* Complementary */
}

.view-btn:hover {
    background-color: #003bbf; /* Darker complementary */
}

.edit-btn {
    background-color: #FF8000; /* Primary */
    color: #22223B;
}

.edit-btn:hover {
    background-color: #cc6600; /* Darker primary */
}

.delete-btn {
    background-color: #D72631; /* Keep red for delete for clarity */
}

.delete-btn:hover {
    background-color: #b71c28;
}

/* Animations */
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 900px) {
    .controls form {
        flex-direction: column;
        max-width: 100%;
    }

    .controls button,  .add-btn {
        width: 100%;
        text-align: center;
    }

    main {
        padding: 25px 20px;
    }

    header {
        padding: 20px 30px;
    }
}


  </style>
  <script>
    // Flash message close handler
    function closeFlashMessage(el) {
        el.parentElement.style.opacity = '0';
        setTimeout(() => el.parentElement.remove(), 400);
    }
  </script>
</head>
<body>
   <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>


<header>
  <h1>Manage Admins</h1>
</header>

<main>
    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="flash-message error" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="flash-message-content">
            &#9888; <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <button aria-label="Close error message" class="flash-close-btn" onclick="closeFlashMessage(this)">×</button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="flash-message success" role="alert" aria-live="polite" aria-atomic="true">
        <div class="flash-message-content">
            &#10004; <?= htmlspecialchars($_SESSION['success_message']) ?>
        </div>
        <button aria-label="Close success message" class="flash-close-btn" onclick="closeFlashMessage(this)">×</button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>
  <section>
    <div class="controls">
      <form method="get" action="manage_users.php" role="search" aria-label="Search users">
        <input
          type="text"
          name="search"
          placeholder="Search username"
          value="<?= htmlspecialchars($search) ?>"
          aria-label="Search admins by username"
        />
        <select name="sort" aria-label="Sort admins" onchange="this.form.submit()">
          <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>Sort by ID</option>
          <option value="username" <?= $sort === 'username' ? 'selected' : '' ?>>Sort by Username</option>
        </select>
        <button type="submit" aria-label="Search admins">Search</button>
      </form>
      <div class="btn-group" role="group" aria-label="Action buttons">

        <a href="add_user.php" class="add-btn" role="button" tabindex="0">Add User</a>
      </div>
    </div>

    <div class="table-wrapper" role="region" aria-labelledby="adminTableLabel" tabindex="0">
      <table aria-describedby="adminTableDesc">
        <caption id="adminTableLabel" class="sr-only">List of Admin Users</caption>
        <thead>
  <tr>
    <th >ID</th>
    <th >Username</th>
    <th >Phone</th>
    <th >Registered At</th>
    <th >Actions</th>
  </tr>
</thead>

        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
       <td><?= date("F j, Y, g:i a", strtotime($row['registered_at'])) ?></td>
                <td class="action-buttons">
                  <a href="edit_admin.php?id=<?= urlencode($row['id']) ?>" class="edit-btn" aria-label="Edit admin <?= htmlspecialchars($row['username']) ?>">Edit</a>
                  <a href="delete_admin.php?id=<?= urlencode($row['id']) ?>" class="delete-btn" aria-label="Delete admin <?= htmlspecialchars($row['username']) ?>" onclick="return confirm('Are you sure you want to delete this admin?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="3" style="padding: 30px 10px; text-align: center; color: #555;">No admins found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

</body>
</html>
