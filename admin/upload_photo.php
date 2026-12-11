<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_id = isset($_POST['session_id']) ? (int) $_POST['session_id'] : 0;

    if ($session_id <= 0) {
        $error = 'Please select a session.';
    } elseif (!isset($_FILES['media']) || $_FILES['media']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'Please select a file to upload.';
    } else {
        $media = $_FILES['media'];
        $mediaName = $media['name'];
        $mediaTmp = $media['tmp_name'];
        $mediaSize = $media['size'];
        $mediaError = $media['error'];

        $mediaExt = strtolower(pathinfo($mediaName, PATHINFO_EXTENSION));

        $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'heic', 'heif', 'ico', 'tiff', 'tif', 'raw'];
        $videoExts = ['mp4', 'mov', 'webm', 'ogg', 'avi', 'mkv', 'flv', 'wmv', 'm4v', '3gp', 'mpg', 'mpeg'];

        // Retrieve MIME type securely if fileinfo is enabled, else fallback to browser-supplied MIME type
        $mime = '';
        if (function_exists('mime_content_type')) {
            $mime = @mime_content_type($mediaTmp);
        }
        if (empty($mime)) {
            $mime = $media['type'];
        }

        $isImage = strpos($mime, 'image/') === 0 || in_array($mediaExt, $imageExts, true);
        $isVideo = strpos($mime, 'video/') === 0 || in_array($mediaExt, $videoExts, true);

        if (!$isImage && !$isVideo) {
            $error = 'Invalid file type. Only image and video files are allowed.';
        } elseif ($mediaError !== UPLOAD_ERR_OK) {
            $error = 'Upload error. Please try again.';
        } elseif ($mediaSize > 50 * 1024 * 1024) {
            $error = 'File too large. Maximum size is 50MB.';
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = uniqid('media_', true) . '.' . $mediaExt;
            $uploadPath = $uploadDir . $newFileName;

            if (move_uploaded_file($mediaTmp, $uploadPath)) {
                $sessionQuery = "SELECT booking.client_id FROM sessions
                                 INNER JOIN booking ON sessions.booking_id = booking.id
                                 WHERE sessions.id = ?";
                $stmt = $conn->prepare($sessionQuery);
                $stmt->bind_param('i', $session_id);
                $stmt->execute();
                $sessionRow = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($sessionRow) {
                    $client_id = (int) $sessionRow['client_id'];
                    $filePath = 'uploads/' . $newFileName;
                    $stmt = $conn->prepare('INSERT INTO photos (session_id, client_id, file_path, uploaded_at) VALUES (?, ?, ?, NOW())');
                    $stmt->bind_param('iis', $session_id, $client_id, $filePath);

                    if ($stmt->execute()) {
                        $_SESSION['success'] = 'Media uploaded successfully.';
                        header('Location: manage_gallery.php');
                        exit;
                    }
                    $error = 'Database error: could not save photo.';
                    $stmt->close();
                } else {
                    $error = 'Selected session was not found.';
                }
            } else {
                $error = 'Failed to save file. Check that the uploads folder is writable.';
            }
        }
    }
}

// Sessions available for upload (Scheduled or Completed — not Cancelled)
$sessions = $conn->query("SELECT
    sessions.id,
    sessions.session_date,
    sessions.session_type,
    sessions.status,
    clients.name AS client_name
    FROM sessions
    INNER JOIN booking ON sessions.booking_id = booking.id
    INNER JOIN clients ON booking.client_id = clients.id
    WHERE sessions.status IN ('Scheduled', 'Completed')
    ORDER BY sessions.session_date DESC");

$sessionList = [];
if ($sessions) {
    while ($row = $sessions->fetch_assoc()) {
        $sessionList[] = $row;
    }
} else {
    $error = $error ?: 'Could not load sessions: ' . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Media | Galol Photography</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary: #FF8000;
            --primary-light: #ffe5cc;
            --primary-dark: #cc6600;
            --secondary: #0055FF;
            --accent: #22223B;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2e9e4;
            color: var(--accent);
            margin: 0;
            padding: 0;
        }

        .page-content {
            padding: 90px 40px 40px;
            margin-left: 250px;
            width: calc(100% - 250px);
            box-sizing: border-box;
        }

        form {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
        }

        select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .alert-info {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
        }

        .drop-zone {
            border: 2px dashed var(--primary);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            color: var(--accent);
            background-color: var(--primary-light);
            margin-bottom: 20px;
            cursor: pointer;
        }

        .drop-zone.dragover {
            background-color: #fff5e6;
        }

        .file-name {
            font-size: 13px;
            color: #666;
            margin-top: 8px;
        }

        #preview {
            margin-top: 15px;
            text-align: center;
        }

        #preview img, #preview video {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
        }

        button[type="submit"] {
            background-color: var(--primary);
            color: #fff;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        button[type="submit"]:hover {
            background-color: var(--primary-dark);
        }

        @media (max-width: 768px) {
            .page-content {
                margin-left: 0;
                width: 100%;
                padding: 100px 20px 20px;
            }
        }
    </style>
</head>
<body>
<div class="flex min-h-screen">
    <?php include '../includes/admin_sidebar.php'; ?>
    <div class="flex-1">
        <?php include '../includes/admin_header.php'; ?>

        <div class="page-content">
            <form id="uploadForm" method="POST" enctype="multipart/form-data" action="upload_photo.php">
                <h2>Upload New Media</h2>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <label for="session_id">Select Session</label>
                <select name="session_id" id="session_id" required>
                    <option value="">-- Choose Session --</option>
                    <?php foreach ($sessionList as $row): ?>
                        <option value="<?= (int) $row['id'] ?>" <?= (isset($_POST['session_id']) && (int) $_POST['session_id'] === (int) $row['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['client_name']) ?> —
                            <?= htmlspecialchars($row['session_type']) ?>
                            (<?= htmlspecialchars($row['session_date']) ?>,
                            <?= htmlspecialchars($row['status']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (count($sessionList) === 0): ?>
                    <div class="alert alert-info">
                        No sessions available. Accept a booking first to create a session, then upload media here.
                    </div>
                <?php endif; ?>

                <label for="mediaInput">Select or Drag File</label>
                <div class="drop-zone" id="dropZone">Drag &amp; Drop Media Here or Click to Select</div>
                <p class="file-name" id="fileName"></p>
                <input type="file" name="media" id="mediaInput" accept="image/*,video/*" required hidden>

                <div id="preview"></div>

                <button type="submit" <?= count($sessionList) === 0 ? 'disabled' : '' ?>>Upload Media</button>
            </form>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const mediaInput = document.getElementById('mediaInput');
    const preview = document.getElementById('preview');
    const fileName = document.getElementById('fileName');
    const uploadForm = document.getElementById('uploadForm');

    dropZone.addEventListener('click', () => mediaInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            mediaInput.files = e.dataTransfer.files;
            showPreview(mediaInput.files[0]);
        }
    });

    mediaInput.addEventListener('change', () => {
        showPreview(mediaInput.files[0]);
    });

    function showPreview(file) {
        preview.innerHTML = '';
        fileName.textContent = file ? 'Selected: ' + file.name : '';
        if (!file) return;

        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            preview.appendChild(img);
        } else if (file.type.startsWith('video/')) {
            const video = document.createElement('video');
            video.src = URL.createObjectURL(file);
            video.controls = true;
            preview.appendChild(video);
        }
    }

    uploadForm.addEventListener('submit', function (e) {
        const sessionId = document.getElementById('session_id').value;
        const file = mediaInput.files[0];

        if (!sessionId) {
            e.preventDefault();
            alert('Please select a session.');
            return;
        }
        if (!file) {
            e.preventDefault();
            alert('Please select a file to upload.');
        }
    });
</script>
</body>
</html>
