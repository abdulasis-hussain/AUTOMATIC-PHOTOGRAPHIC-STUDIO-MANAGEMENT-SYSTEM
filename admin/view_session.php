<?php 
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No session ID provided.";
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT 
            sessions.id, 
            sessions.booking_id, 
            sessions.session_date, 
            sessions.status, 
            clients.name AS client_name, 
            booking.date AS booking_date 
          FROM sessions 
          INNER JOIN booking ON sessions.booking_id = booking.id 
          INNER JOIN clients ON booking.client_id = clients.id 
          WHERE sessions.id = $id";

$result = $conn->query($query);
$session = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Session Details - Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        }

        .status-pill {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-scheduled {
            background-color: rgba(0, 85, 255, 0.1);
            color: #0055ff;
        }

        .status-completed {
            background-color: rgba(0, 128, 0, 0.1);
            color: #008000;
        }

        .status-cancelled {
            background-color: rgba(255, 0, 0, 0.1);
            color: #ff0000;
        }

        .info-item {
            transition: all 0.2s ease;
        }

        .info-item:hover {
            background-color: rgba(0, 85, 255, 0.05);
            transform: translateX(4px);
            border-color: rgba(0, 85, 255, 0.3);
        }

        .btn-primary {
            background-color: #ff8000;
            color: white;
        }

        .btn-primary:hover {
            background-color: #e67300;
            box-shadow: 0 4px 12px rgba(255, 128, 0, 0.3);
        }

        .btn-secondary {
            background-color: #0055ff;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #004ce6;
            box-shadow: 0 4px 12px rgba(0, 85, 255, 0.3);
        }

        .link-hover {
            transition: all 0.2s ease;
        }

        .link-hover:hover {
            color: #0055ff;
        }

        .icon-accent {
            color: #0055ff;
        }
    </style>
</head>
<body class="bg-[#FFF5E6] min-h-screen">
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <div class="ml-0 md:ml-64 pt-20 px-4 pb-8">
        <?php if ($session): ?>
        <div class="max-w-2xl mx-auto glass-card rounded-2xl overflow-hidden animate-fade-in">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#FF8000] to-[#FFA64D] px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Session Details</h1>
                        <p class="text-[#FFE5CC] text-sm mt-1">
                            Session ID: #<?= htmlspecialchars($session['id']) ?>
                        </p>
                    </div>
                    <span class="status-pill status-<?= strtolower($session['status']) ?>">
                        <?= htmlspecialchars($session['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="space-y-4">
                    <!-- Client Info -->
                    <div class="info-item p-4 rounded-lg border border-[#FFE5CC]">
                        <div class="flex items-center mb-3">
                            <div class="bg-[#0055FF] bg-opacity-10 p-2 rounded-full mr-3">
                                <i class="fas fa-user icon-accent"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-[#FF8000]">Client Information</h3>
                        </div>
                        <div class="pl-10">
                            <p class="text-[#FF8000] font-medium"><?= htmlspecialchars($session['client_name']) ?></p>
                        </div>
                    </div>

                    <!-- Session Details -->
                    <div class="info-item p-4 rounded-lg border border-[#FFE5CC]">
                        <div class="flex items-center mb-3">
                            <div class="bg-[#0055FF] bg-opacity-10 p-2 rounded-full mr-3">
                                <i class="fas fa-calendar-alt icon-accent"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-[#FF8000]">Session Details</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pl-10">
                            <div>
                                <p class="text-sm text-[#0055FF]">Booking ID</p>
                                <p class="text-[#FF8000] font-medium">#<?= htmlspecialchars($session['booking_id']) ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-[#0055FF]">Booking Date</p>
                                <p class="text-[#FF8000] font-medium"><?= htmlspecialchars($session['booking_date']) ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-[#0055FF]">Session Date</p>
                                <p class="text-[#FF8000] font-medium"><?= htmlspecialchars($session['session_date']) ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-[#0055FF]">Status</p>
                                <p class="text-[#FF8000] font-medium"><?= htmlspecialchars($session['status']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex flex-col sm:flex-row justify-between items-center">
                    <a href="manage_sessions.php" class="flex items-center text-[#FF8000] link-hover">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Sessions
                    </a>
                  
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="max-w-2xl mx-auto glass-card rounded-2xl overflow-hidden animate-fade-in">
            <div class="p-8 text-center">
                <div class="bg-[#FFE5CC] text-[#FF8000] p-4 rounded-lg inline-flex items-center justify-center mx-auto max-w-max">
                    <i class="fas fa-exclamation-circle text-xl mr-2"></i>
                    <span class="font-bold">Session not found</span>
                </div>
                <a href="manage_sessions.php" class="mt-6 inline-flex items-center text-[#FF8000] link-hover">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Sessions
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function confirmAction() {
            if (confirm('Are you sure you want to cancel this session?')) {
                window.location.href = 'cancel_session.php?id=<?= $id ?>';
            }
        }
    </script>
</body>
</html>
