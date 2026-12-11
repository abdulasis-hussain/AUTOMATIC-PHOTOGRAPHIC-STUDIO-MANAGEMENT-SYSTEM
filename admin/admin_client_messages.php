<?php 
require '../includes/db.php';
require '../includes/check_admin_auth.php';

$success = '';
$error = '';

// Handle reply
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message_id'], $_POST['reply'])) {
    $stmt = $conn->prepare("UPDATE messages SET reply = ? WHERE id = ?");
    $stmt->bind_param("si", $_POST['reply'], $_POST['message_id']);
    if ($stmt->execute()) $success = "Reply sent successfully.";
    else $error = "Failed to send reply.";
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_message_id'])) {
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $_POST['delete_message_id']);
    if ($stmt->execute()) $success = "Message deleted successfully.";
    else $error = "Failed to delete message.";
}

// Session filter
$filter_session_type = $_GET['session_type'] ?? '';

// Get distinct session types for the dropdown
$sessionTypes = [];
$typeResult = $conn->query("SELECT DISTINCT session_type FROM sessions WHERE session_type IS NOT NULL");
while ($typeRow = $typeResult->fetch_assoc()) {
    $sessionTypes[] = $typeRow['session_type'];
}

// Get messages with optional session filter
$query = "
    SELECT 
        m.id, 
        m.subject, 
        m.message, 
        m.reply, 
        c.name AS client_name, 
        c.id AS client_id,
        s.session_date,
        s.session_type
    FROM messages m
    INNER JOIN clients c ON m.client_id = c.id
    LEFT JOIN sessions s ON m.session_id = s.id
";

if (!empty($filter_session_type)) {
    $query .= " WHERE s.session_type = '" . $conn->real_escape_string($filter_session_type) . "'";
}

$query .= " ORDER BY m.id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Client Messages - Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF8000',
                        primaryLight: '#ffe5cc',
                        primaryDark: '#cc6600',
                        secondary: '#0055FF',
                        accent: '#22223B',
                    }
                }
            }
        }
    </script>
    <style>
        .message-card { transition: all 0.3s ease; }
        .message-card:hover { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .reply-textarea { min-height: 100px; transition: border-color 0.3s ease; }
        .reply-textarea:focus {
            border-color: #FF8000;
            box-shadow: 0 0 0 2px rgba(255, 128, 0, 0.2);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
<div class="flex min-h-screen">
    <?php include '../includes/admin_sidebar.php'; ?>
    <div class="flex-1">
        <?php include '../includes/admin_header.php'; ?>
        <main class="p-6">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-accent mb-2">Client Messages</h1>
                    <div class="flex items-center text-gray-500">
                        <i class="fas fa-envelope-open-text mr-2"></i>
                        <span>Manage and respond to client inquiries</span>
                    </div>
                </div>

                <!-- Alerts -->
                <?php if ($success): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg fade-in" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <p><?= htmlspecialchars($success) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg fade-in" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p><?= htmlspecialchars($error) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Filter Options -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <div class="relative">
                                <input type="text" id="search" placeholder="Search messages..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            </div>
                        </div>
                        <div class="min-w-[200px]">
                            <label for="filter" class="block text-sm font-medium text-gray-700 mb-1">Filter</label>
                            <select id="filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <option>All Messages</option>
                                <option>Replied</option>
                                <option>Pending Reply</option>
                            </select>
                        </div>
                        <div class="min-w-[200px]">
                            <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                            <select id="sort" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <option>Newest First</option>
                                <option>Oldest First</option>
                            </select>
                        </div>
                        <div class="min-w-[200px]">
                            <label for="sessionFilter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Session Type</label>
                            <select id="sessionFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <option value="">All Sessions</option>
                                <?php foreach ($sessionTypes as $type): ?>
                                    <option value="<?= htmlspecialchars($type) ?>" <?= ($type === $filter_session_type) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($type) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Message List -->
                <div class="space-y-4">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <article class="message-card bg-white rounded-xl shadow-sm overflow-hidden border-l-4 border-primary fade-in">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-800"><?= htmlspecialchars($row['subject']) ?></h3>
                                        <div class="flex items-center mt-1 text-sm text-gray-600">
                                            <i class="fas fa-user mr-1"></i>
                                            <span><?= htmlspecialchars($row['client_name']) ?> (ID: <?= $row['client_id'] ?>)</span>
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <i class="far fa-clock mr-1"></i>
                                        <span>Today</span>
                                    </div>
                                </div>
                                <?php if (!empty($row['session_date'])): ?>
                                    <div class="text-sm text-gray-600 mt-1">
                                        <i class="fas fa-camera-retro mr-1"></i>
                                        <span class="font-medium">Session:</span>
                                        <?= htmlspecialchars($row['session_type']) ?> on <?= htmlspecialchars($row['session_date']) ?> 
                                    </div>
                                <?php endif; ?>
                                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                                    <p class="text-gray-700"><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                                </div>
                                <?php if (!empty($row['reply'])): ?>
                                    <div class="bg-primaryLight p-4 rounded-lg mb-4">
                                        <div class="flex items-center mb-2">
                                            <div class="bg-primary text-white p-1 rounded-full mr-2">
                                                <i class="fas fa-reply text-xs"></i>
                                            </div>
                                            <span class="font-medium text-gray-800">Admin Reply</span>
                                        </div>
                                        <p class="text-gray-700 pl-8"><?= nl2br(htmlspecialchars($row['reply'])) ?></p>
                                    </div>
                                <?php else: ?>
                                    <form class="reply-form" method="POST">
                                        <input type="hidden" name="message_id" value="<?= $row['id'] ?>">
                                        <label for="reply_<?= $row['id'] ?>" class="block text-sm font-medium text-gray-700 mb-2">Your Reply</label>
                                        <textarea name="reply" id="reply_<?= $row['id'] ?>" required class="reply-textarea w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
                                        <div class="flex justify-end space-x-3 mt-3">
                                            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition-colors flex items-center">
                                                <i class="fas fa-paper-plane mr-2"></i> Send Reply
                                            </button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <div class="bg-gray-50 px-6 py-3 flex justify-end">
                                <form method="POST">
                                    <input type="hidden" name="delete_message_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                        <i class="fas fa-trash-alt mr-2"></i> Delete Message
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    document.getElementById('search').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('.message-card').forEach(msg => {
            msg.style.display = msg.textContent.toLowerCase().includes(searchTerm) ? 'block' : 'none';
        });
    });

    document.getElementById('filter').addEventListener('change', function(e) {
        const filter = e.target.value;
        document.querySelectorAll('.message-card').forEach(msg => {
            const hasReply = msg.querySelector('.reply-form') === null;
            msg.style.display = (
                filter === 'All Messages' ||
                (filter === 'Replied' && hasReply) ||
                (filter === 'Pending Reply' && !hasReply)
            ) ? 'block' : 'none';
        });
    });

    document.getElementById('sessionFilter').addEventListener('change', function () {
        const selected = this.value;
        const url = new URL(window.location.href);
        if (selected) {
            url.searchParams.set('session_type', selected);
        } else {
            url.searchParams.delete('session_type');
        }
        window.location.href = url.toString();
    });
</script>
</body>
</html>
