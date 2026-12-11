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
$query = "SELECT * FROM photos WHERE id = $id";
$result = $conn->query($query);
$photo = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPath = $conn->real_escape_string($_POST['file_path']);

    $update = "UPDATE photos SET file_path = '$newPath' WHERE id = $id";
    if ($conn->query($update)) {
        header("Location: manage_gallery.php");
        exit();
    } else {
        $error = "Failed to update.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Gallery Image - Galol Photography</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2e9e4;
            color: #22223B;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            color: #4A4E69;
        }

        form label {
            font-weight: bold;
            display: block;
            margin-bottom: .5rem;
        }

        form input[type="text"] {
            width: 100%;
            padding: 0.75rem;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 1rem;
            transition: border 0.3s;
        }

        form input[type="text"]:focus {
            border-color: #4A4E69;
            outline: none;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-group input[type="submit"],
        .btn-group a {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1rem;
            background-color: #4A4E69;
            color: white;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-group input[type="submit"]:hover,
        .btn-group a:hover {
            background-color: #6C6685;
            transform: translateY(-2px);
        }

        .error {
            color: #b00020;
            background-color: #f8d7da;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 1rem;
        }

        @media (max-width: 600px) {
            .container {
                padding: 1.5rem;
                border-radius: 10px;
            }

            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container" role="main" aria-labelledby="edit-image-header">
        <h2 id="edit-image-header">Edit Image Path</h2>

        <?php if (isset($error)) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>

        <form method="POST">
            <label for="file_path">Image Path:</label>
            <input type="text" id="file_path" name="file_path" value="<?= htmlspecialchars($photo['file_path']) ?>" required>

            <div class="btn-group">
                <input type="submit" value="Update">
                <a href="manage_gallery.php">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
