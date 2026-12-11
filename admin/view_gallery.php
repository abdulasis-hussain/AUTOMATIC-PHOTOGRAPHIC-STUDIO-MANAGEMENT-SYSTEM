<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No image ID provided.";
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT photos.*, sessions.session_date, clients.name AS client_name 
          FROM photos 
          INNER JOIN sessions ON photos.session_id = sessions.id 
          INNER JOIN booking ON sessions.booking_id = booking.id 
          INNER JOIN clients ON booking.client_id = clients.id 
          WHERE photos.id = $id";

$result = $conn->query($query);
$image = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Gallery Image</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #F2E9E4;
            padding: 40px;
            color: #22223B;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        img {
            max-width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        p {
            margin: 10px 0;
        }
        a {
            display: inline-block;
            background: #4A4E69;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            margin-top: 20px;
        }
        a:hover {
            background: #6C6685;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Image Details</h2>
        <?php if ($image): ?>
            <img src="../<?= htmlspecialchars($image['file_path']) ?>" alt="Gallery Image">
            <p><strong>Client:</strong> <?= htmlspecialchars($image['client_name']) ?></p>
            <p><strong>Session Date:</strong> <?= htmlspecialchars($image['session_date']) ?></p>
            <p><strong>Uploaded At:</strong> <?= htmlspecialchars($image['uploaded_at']) ?></p>
            <a href="manage_gallery.php">Back to Gallery</a>
        <?php else: ?>
            <p>Image not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
