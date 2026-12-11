<?php  
require '../../includes/db.php';
require '../../includes/check_client_auth.php';

$client_id = $_SESSION['client_id'] ?? null;
$success = $error = "";
$client_email = "";
$client_name = "Client";

if ($client_id) {
    $stmt = $conn->prepare("SELECT email, name FROM clients WHERE id = ?");
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $client_email = $row['email'];
        $client_name = htmlspecialchars($row['name']);
    }
}

$sessions = [];
$sessionStmt = $conn->prepare("
    SELECT
        s.id AS session_id,
        b.session_type,
        COALESCE(s.session_date, b.date) AS session_date,
        COALESCE(s.status, b.status) AS status_label,
        c.name AS client_name
    FROM booking b
    INNER JOIN clients c ON b.client_id = c.id
    LEFT JOIN sessions s ON s.booking_id = b.id
        AND (s.status IS NULL OR s.status NOT IN ('Cancelled'))
    WHERE b.client_id = ?
    ORDER BY session_date DESC, b.id DESC
");
$sessionStmt->bind_param("i", $client_id);
$sessionStmt->execute();
$sessionResult = $sessionStmt->get_result();
while ($row = $sessionResult->fetch_assoc()) {
    $sessions[] = $row;
}
$sessionStmt->close();

$selected_session_id = $_POST['session_id'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    $session_id = !empty($_POST['session_id']) ? intval($_POST['session_id']) : null;

    if (!empty($subject) && !empty($message_text)) {
        $insertQuery = $conn->prepare("INSERT INTO messages (client_id, session_id, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $insertQuery->bind_param("iiss", $client_id, $session_id, $subject, $message_text);

        if ($insertQuery->execute()) {
            $success = "Message sent successfully!";
        } else {
            $error = "Failed to send message. Please try again.";
        }

        $insertQuery->close();
    } else {
        $error = "Subject and message cannot be empty.";
    }
}

$messageQuery = $conn->prepare("
    SELECT m.id, m.subject, m.message AS client_message, m.reply AS admin_reply, m.created_at,
           s.session_type, s.session_date
    FROM messages m
    LEFT JOIN sessions s ON m.session_id = s.id
    WHERE m.client_id = ?
    ORDER BY m.created_at DESC
");
$messageQuery->bind_param("i", $client_id);
$messageQuery->execute();
$messageResult = $messageQuery->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Contact Admin | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0c1a64a.js" crossorigin="anonymous"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF8000',
                        primaryLight: '#FFF8F2',
                        secondary: '#0055FF',
                        accent: '#22223B',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-primaryLight">
    <?php include '../../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../../includes/client_header.php'; ?>
        <main class="p-6 lg:p-8 max-w-full box-border">
            <div class="max-w-3xl mx-auto space-y-8 w-full">
                <div class="bg-white rounded-xl shadow-xl w-full">
                    <div class="p-6 sm:p-8">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-accent">Send a Message</h2>
                        </div>
                        <?php if ($success): ?>
                            <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <form method="POST" action="client_message.php" class="space-y-6 w-full">
                            <div>
                                <label for="email" class="block text-sm font-medium text-accent mb-2">Your Email</label>
                                <input type="email" name="email" id="email" value="<?= htmlspecialchars($client_email) ?>" readonly required class="w-full px-4 py-3 border rounded-lg bg-gray-50" />
                            </div>
                            <div>
                                <label for="session_id" class="block text-sm font-medium text-accent mb-2">Related Session <span class="text-accent/50 font-normal">(optional)</span></label>
                                <select name="session_id" id="session_id" class="w-full px-4 py-3 border rounded-lg bg-white">
                                    <option value="">-- Select client / session (optional) --</option>
                                    <?php foreach ($sessions as $s): ?>
                                        <?php
                                        $optionValue = !empty($s['session_id']) ? (int) $s['session_id'] : '';
                                        $optionLabel = htmlspecialchars($s['client_name'])
                                            . ' — ' . htmlspecialchars($s['session_type'])
                                            . ' (' . htmlspecialchars($s['session_date']) . ')'
                                            . ' — ' . htmlspecialchars($s['status_label']);
                                        ?>
                                        <option value="<?= $optionValue ?>" <?= (string) $selected_session_id === (string) $optionValue ? 'selected' : '' ?>>
                                            <?= $optionLabel ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($sessions)): ?>
                                    <p class="mt-2 text-sm text-accent/60">No bookings or sessions yet. You can still send a general message below.</p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-accent mb-2">Subject</label>
                                <input type="text" name="subject" id="subject" required class="w-full px-4 py-3 border rounded-lg" />
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-accent mb-2">Message</label>
                                <textarea name="message" id="message" required rows="5" class="w-full px-4 py-3 border rounded-lg"></textarea>
                            </div>
                            <button type="submit" class="w-full px-6 py-3 bg-primary text-white font-medium rounded-lg">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
