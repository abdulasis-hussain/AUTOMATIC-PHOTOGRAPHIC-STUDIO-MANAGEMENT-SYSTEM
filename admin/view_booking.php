<?php 
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Booking ID not provided.");
}

$id = intval($_GET['id']);
$query = "SELECT booking.*, clients.name AS client_name 
          FROM booking 
          JOIN clients ON booking.client_id = clients.id 
          WHERE booking.id = $id";
$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    die("Booking not found.");
}

$booking = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Booking Details - Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        :root {
            --primary: #FF8000;
            --secondary: #0055FF;
            --light: #F2E9E4;
            --dark: #22223B;
        }

        body {
            background-color: var(--light);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 128, 0, 0.05) 0%, rgba(255, 128, 0, 0.05) 90%),
                radial-gradient(circle at 90% 80%, rgba(0, 85, 255, 0.05) 0%, rgba(0, 85, 255, 0.05) 90%);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 12px 40px rgba(255, 128, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-pill {
            padding: 0.5rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .status-confirmed {
            background-color: rgba(255, 128, 0, 0.15);
            color: #FF8000;
            box-shadow: 0 2px 12px rgba(255, 128, 0, 0.25);
        }

        .status-pending {
            background-color: rgba(0, 85, 255, 0.15);
            color: #0055FF;
            box-shadow: 0 2px 12px rgba(0, 85, 255, 0.25);
        }

        .status-cancelled {
            background-color: rgba(255, 128, 0, 0.15);
            color: #FF8000;
            box-shadow: 0 2px 12px rgba(255, 128, 0, 0.25);
        }

        .info-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid transparent;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.9), rgba(255, 248, 240, 0.9));
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(255, 128, 0, 0.1);
            border-left-color: #FF8000;
        }

        .detail-icon {
            background: rgba(255, 255, 255, 0.3);
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .back-btn {
            transition: all 0.3s ease;
            color: #FF8000;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            background: rgba(255, 128, 0, 0.1);
        }

        .back-btn:hover {
            transform: translateX(-4px);
            color: #0055FF;
            background: rgba(0, 85, 255, 0.1);
        }

        .gradient-header {
            background: linear-gradient(135deg, #FF8000 0%, #FFAA33 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            transform: rotate(30deg);
        }

        .info-label {
            color: #0055FF;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: #22223B;
            font-weight: 500;
            font-size: 1.05rem;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body class="min-h-screen font-['Poppins',sans-serif]">
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <div class="ml-0 md:ml-64 pt-20 px-4 pb-8">
        <div class="max-w-3xl mx-auto glass-card rounded-2xl overflow-hidden animate-fade-in">
            <!-- Header with enhanced gradient background -->
            <div class="gradient-header px-8 py-6">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between relative z-10">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center">
                            <div class="detail-icon mr-4">
                                <i class="fas fa-calendar-check text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-white">Booking Details</h1>
                                <p class="text-white/90 text-sm mt-1">Booking ID: #<?= $id ?></p>
                            </div>
                        </div>
                    </div>
                    <span class="status-pill status-<?= strtolower($booking['status']) ?>">
                        <i class="fas fa-circle mr-2 text-[0.6rem]"></i>
                        <?= htmlspecialchars($booking['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="space-y-6">
                    <!-- Client Information Card -->
                    <div class="info-card p-6 rounded-xl border border-[#FFE0B2]">
                        <div class="flex items-center mb-4">
                            <div class="bg-[#FF8000]/10 p-3 rounded-full mr-4">
                                <i class="fas fa-user-circle text-[#FF8000] text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-[#FF8000]">Client Information</h3>
                        </div>
                        <div class="pl-16">
                            <div class="flex items-center gap-3">
                                <div class="bg-[#FF8000]/10 p-2 rounded-lg">
                                    <i class="fas fa-user-tag text-[#FF8000] text-sm"></i>
                                </div>
                                <div>
                                    <p class="info-label">Client Name</p>
                                    <p class="info-value"><?= htmlspecialchars($booking['client_name']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details Card -->
                    <div class="info-card p-6 rounded-xl border border-[#FFE0B2]">
                        <div class="flex items-center mb-4">
                            <div class="bg-[#FF8000]/10 p-3 rounded-full mr-4">
                                <i class="fas fa-info-circle text-[#FF8000] text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-[#FF8000]">Booking Details</h3>
                        </div>

                        <div class="pl-16">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Date and Time -->
                                <div class="space-y-5">
                                    <div>
                                        <div class="flex items-center info-label">
                                            <i class="far fa-calendar-alt mr-2"></i>
                                            <span>Date</span>
                                        </div>
                                        <p class="info-value"><?= htmlspecialchars($booking['date']) ?></p>
                                    </div>

                                    <div>
                                        <div class="flex items-center info-label">
                                            <i class="far fa-clock mr-2"></i>
                                            <span>Time</span>
                                        </div>
                                        <p class="info-value"><?= htmlspecialchars($booking['time']) ?></p>
                                    </div>
                                </div>

                                <!-- Session Info -->
                                <div class="space-y-5">
                                    <div>
                                        <div class="flex items-center info-label">
                                            <i class="fas fa-camera mr-2"></i>
                                            <span>Session Type</span>
                                        </div>
                                        <p class="info-value"><?= htmlspecialchars($booking['session_type']) ?></p>
                                    </div>

                                    <div>
                                        <div class="flex items-center info-label">
                                            <i class="fas fa-hourglass-half mr-2"></i>
                                            <span>Duration</span>
                                        </div>
                                        <p class="info-value"><?= htmlspecialchars($booking['duration'] ?? '2 hours') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-10 flex flex-col sm:flex-row justify-between items-center">
                    <a href="manage_bookings.php" class="back-btn flex items-center transition-colors font-medium">
                        <i class="fas fa-arrow-left mr-3"></i> Back to Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>