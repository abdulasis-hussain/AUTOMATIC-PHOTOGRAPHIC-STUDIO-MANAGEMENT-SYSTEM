<?php   
require '../includes/db.php';
require '../includes/check_admin_auth.php';

$sortChoice = $_GET['sort'] ?? 'newest';
$sortDir = ($sortChoice === 'oldest') ? 'ASC' : 'DESC';
$arrow = $sortDir === 'DESC' ? '↑' : '↓';

$query = "SELECT 
            photos.id, 
            photos.file_path, 
            photos.uploaded_at, 
            sessions.session_date, 
            sessions.session_type,  
            clients.id AS client_id,
            clients.name AS client_name
          FROM photos 
          INNER JOIN sessions ON photos.session_id = sessions.id
          INNER JOIN booking ON sessions.booking_id = booking.id
          INNER JOIN clients ON booking.client_id = clients.id
          ORDER BY photos.uploaded_at $sortDir, photos.id $sortDir";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Gallery | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { 
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #fff8f0; /* lightened for harmony with #FF8000 */
    color: #222;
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
    box-shadow: 0 8px 24px rgba(255, 128, 0, 0.15);
    transition: box-shadow 0.3s ease;
}
section:hover {
    box-shadow: 0 12px 32px rgba(0, 85, 255, 0.25);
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
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    align-items: center;
}

.controls form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}

select, button, .upload-btn, .btn-report {
    padding: 8px 12px;
    font-size: 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

select {
    background-color: #fff2e6;
    color: #333;
    border: 1px solid #FF8000;
}

button, .upload-btn {
    background-color: #FF8000;
    color: #fff;
}

.btn-report {
    background-color: #FF8000;
    color: #fff;
    text-decoration: none;
}

.upload-btn {
    text-decoration: none;
}

.upload-btn:hover,
.btn-report:hover,
button:hover {
    background-color: #0055FF;
    color: #fff;
}

.table-wrapper {
    overflow-x: auto;
    background-color: #fff;
    padding: 16px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

th, td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background-color: #FF8000;
    color: white;
    position: sticky;
    top: 0;
}

tr:hover {
    background-color: #fff3e5;
}

.thumbnail {
    width: 100px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.action-buttons a {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    color: #fff;
    transition: background-color 0.3s ease;
}

.view-btn {
    background-color: #0055FF;
}

.delete-btn {
    background-color: #FF8000;
}

.action-buttons a:hover {
    background-color: #0055FF;
    opacity: 1;
}

@media (max-width: 768px) {
    main {
        padding: 20px;
    }

    .controls {
        flex-direction: column;
        align-items: flex-start;
    }

    .controls form {
        flex-direction: column;
        align-items: flex-start;
    }

    .action-buttons {
        flex-direction: column;
        gap: 6px;
    }

    .thumbnail {
        width: 80px;
    }
}

    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>
<?php include '../includes/admin_header.php'; ?>

<main>
    <header>
        <h1>Manage Gallery</h1>
    </header>
<section>
    <div class="controls">
        <form method="GET" action="manage_gallery.php" aria-label="Sort gallery">
            <label for="sort_by">Sort By:</label>
            <select name="sort" id="sort_by" aria-label="Sort gallery by" onchange="this.form.submit()">
                <option value="newest" <?= $sortChoice === 'newest' ? 'selected' : '' ?>>Newest First</option>
                <option value="oldest" <?= $sortChoice === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
            </select>
            <button type="submit">Sort</button>
        </form>
        <a href="upload_photo.php" class="upload-btn" aria-label="Upload a new photo">+ Upload New Photo</a>
        <a href="generate_gallery_report.php" class="btn-report" aria-label="Generate gallery report">Generate Report</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client ID</th>
                    <th>Client Name</th>
                    <th>Session Date</th>
                    <th>Session Type</th>
                    <th>Uploaded At</th>
                    <th>Media</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['client_id']) ?></td>
                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                            <td><?= htmlspecialchars($row['session_date']) ?></td>
                            <td><?= htmlspecialchars($row['session_type']) ?></td>
                            <td><?= htmlspecialchars($row['uploaded_at']) ?></td>
                            <td>
    <?php
    $file_path = htmlspecialchars($row['file_path']);
    $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    
    $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'heic', 'heif', 'ico', 'tiff', 'tif', 'raw'];
    $videoExts = ['mp4', 'mov', 'webm', 'ogg', 'avi', 'mkv', 'flv', 'wmv', 'm4v', '3gp', 'mpg', 'mpeg'];

    if (in_array($extension, $imageExts, true)) {
        // Display image
        echo '<img src="../' . $file_path . '" class="thumbnail" alt="Gallery Image">';
    } elseif (in_array($extension, $videoExts, true)) {
        // Display video
        $mimeType = 'video/' . ($extension === 'mov' ? 'quicktime' : $extension);
        echo '<video class="thumbnail" controls>
                <source src="../' . $file_path . '" type="' . $mimeType . '">
                Your browser does not support the video tag.
              </video>';
    } else {
        // Unsupported file
        echo 'Unsupported file type (' . htmlspecialchars($extension) . ')';
    }
    ?>
</td>

                            <td class="action-buttons">
                                <a href="../<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="view-btn" aria-label="View photo">View</a>
                                <a href="delete_gallery.php?id=<?= $row['id'] ?>" class="delete-btn" aria-label="Delete photo" onclick="return confirm('Are you sure you want to delete this image?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">No gallery entries found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </section>
</main>
</body>
</html>
