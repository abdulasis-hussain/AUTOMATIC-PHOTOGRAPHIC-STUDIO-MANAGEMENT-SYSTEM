<?php  
require '../includes/db.php';
require '../includes/check_client_auth.php'; // Ensure session is valid

$client_id = $_SESSION['client_id'] ?? null;
$success = $error = "";
$client_email = "";
$client_name = "Client";

// Fetch client email and name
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

// Fetch client's bookings and linked sessions (for optional related session picker)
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

// Handle form submission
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

// Fetch messages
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
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-in-out',
                        'zoom-in': 'zoomIn 0.3s ease-in-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        zoomIn: {
                            '0%': { transform: 'scale(0.95)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 128, 0, 0.2);
        }

        .message-card {
            transition: all 0.2s ease;
        }

        .message-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-primaryLight">
    <?php include '../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../includes/client_header.php'; ?>

        <main class="p-6 lg:p-8 max-w-full box-border">
            <div class="max-w-3xl mx-auto space-y-8 w-full">

                <!-- Contact Form Section -->
                <div class="bg-white rounded-xl shadow-xl animate-zoom-in w-full">
                    <div class="p-6 sm:p-8">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-envelope text-primary text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-accent">Send a Message</h2>
                            <p class="text-accent/60 mt-2">Questions about bookings, sessions, or photos</p>
                        </div>

                            <?php if ($success): ?>
                                <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg border border-green-100">
                                    <?= htmlspecialchars($success) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg border border-red-100">
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>

                        <form method="POST" action="client_message.php" class="space-y-6 w-full">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-accent mb-2">Your Email</label>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        id="email" 
                                        value="<?= htmlspecialchars($client_email) ?>" 
                                        readonly 
                                        required
                                        class="w-full px-4 py-3 border border-primary/30 rounded-lg bg-gray-50 text-gray-500" />
                                </div>

                                <div>
                                    <label for="session_id" class="block text-sm font-medium text-accent mb-2">Related Session <span class="text-accent/50 font-normal">(optional)</span></label>
                                    <select
                                        name="session_id"
                                        id="session_id"
                                        class="w-full px-4 py-3 border border-primary/30 rounded-lg bg-white focus:ring-primary focus:border-primary transition-all"
                                    >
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
                                    <input 
                                        type="text" 
                                        name="subject" 
                                        id="subject" 
                                        required
                                        class="w-full px-4 py-3 border border-primary/30 rounded-lg focus:ring-primary focus:border-primary transition-all"
                                        placeholder="What's your message about?"
                                    />
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-medium text-accent mb-2">Message</label>
                                    <textarea 
                                        name="message" 
                                        id="message" 
                                        required
                                        rows="5"
                                        class="w-full px-4 py-3 border border-primary/30 rounded-lg focus:ring-primary focus:border-primary transition-all"
                                        placeholder="Type your message here..."
                                    ></textarea>
                                </div>

                            <button
                                type="submit"
                                class="w-full px-6 py-3 bg-primary hover:bg-primary/90 text-white font-medium rounded-lg transition-all flex items-center justify-center gap-2"
                            >
                                <i class="fas fa-paper-plane"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Message History Section -->
                    <?php if ($messageResult->num_rows > 0): ?>
                        <div class="bg-white rounded-xl shadow-xl overflow-hidden animate-zoom-in">
                            <div class="p-8">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                                    <div class="text-center md:text-left mb-4 md:mb-0">
                                        <h2 class="text-2xl font-bold text-accent">Your Message History</h2>
                                        <p class="text-accent/60 mt-2">All your previous conversations</p>
                                    </div>
                                    <div class="w-full md:w-64">
                                        <input 
                                            type="text" 
                                            id="searchInput" 
                                            placeholder="Search by subject..."
                                            class="w-full px-4 py-2 border border-primary/30 rounded-lg focus:ring-primary focus:border-primary transition-all"
                                        />
                                    </div>
                                </div>

                                <div class="space-y-6">
                                    <?php while ($message = $messageResult->fetch_assoc()): ?>
                                        <div 
                                            class="message-card bg-white p-6 rounded-lg border border-gray-100 shadow-sm" 
                                            data-subject="<?= strtolower(htmlspecialchars($message['subject'])) ?>"
                                        >
                                            <?php if (!empty($message['session_type'])): ?>
                                                <div class="mt-2 text-sm text-accent/60 italic">
                                                    Related Session: <?= htmlspecialchars($message['session_type']) ?> (<?= htmlspecialchars($message['session_date']) ?>)
                                                </div>
                                            <?php endif; ?>

                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h3 class="text-lg font-semibold text-accent"><?= htmlspecialchars($message['subject']) ?></h3>
                                                    <div class="flex items-center text-sm text-accent/60 mt-1">
                                                        <i class="far fa-clock mr-1"></i>
                                                        <?= date("F j, Y, g:i a", strtotime($message['created_at'])) ?>
                                                    </div>
                                                </div>
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold text-white <?= empty($message['admin_reply']) ? 'bg-secondary' : 'bg-primary' ?>">
                                                    <?= empty($message['admin_reply']) ? 'Pending' : 'Replied' ?>
                                                </span>
                                            </div>

                                            <div class="mt-4 bg-primaryLight/50 p-4 rounded-lg">
                                                <div class="flex items-center mb-2">
                                                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center mr-3 text-primary text-lg font-bold">C</div>
                                                    <p class="text-accent whitespace-pre-line"><?= nl2br(htmlspecialchars($message['client_message'])) ?></p>
                                                </div>
                                                <?php if (!empty($message['admin_reply'])): ?>
                                                    <div class="flex items-center mt-4 pt-4 border-t border-primary/20">
                                                        <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center mr-3 text-secondary text-lg font-bold">A</div>
                                                        <p class="text-secondary whitespace-pre-line"><?= nl2br(htmlspecialchars($message['admin_reply'])) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-accent/80 mt-12">You have no previous messages.</p>
                    <?php endif; ?>

            </div>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const filter = this.value.toLowerCase();
                document.querySelectorAll('.message-card').forEach(card => {
                    const subject = card.getAttribute('data-subject');
                    card.style.display = subject.includes(filter) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>
