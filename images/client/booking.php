<?php 
require '../includes/check_client_auth.php';
require '../../includes/db.php';

$client_id = $_SESSION['client_id'];

// Fetch client name
$query = "SELECT name FROM clients WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();

$client_name = ($result->num_rows === 1) ? htmlspecialchars($result->fetch_assoc()['name']) : "Client";

// Prices per session type
$session_prices = [
    'Portrait' => 1.5,
    'Event' => 4,
    'Product' => 10,
    'Wedding' => 150
];

// Handle final form submission after confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs (basic)
    $session_type = $_POST['session_type'] ?? '';
    $session_date = $_POST['date'] ?? '';
    $session_time = $_POST['time'] ?? '';

    if (array_key_exists($session_type, $session_prices) && $session_date && $session_time) {
        $insert_booking = "INSERT INTO booking (client_id, session_type, date, time,  payment_status, status) VALUES (?, ?, ? ,?, 'pending', 'Upcoming')";
        $stmt = $conn->prepare($insert_booking);
        $stmt->bind_param("isss", $client_id, $session_type, $session_date, $session_time);

        $message = $stmt->execute() ? "✅ Your session has been successfully booked!" : "❌ There was an error booking your session. Please try again.";
        $stmt->close();
    } else {
        $message = "❌ Invalid booking details. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Book New Session | Galol Photography</title>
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
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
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

        .form-input:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(0, 85, 255, 0.2);
        }
        
        .confirmation-glow {
            box-shadow: 0 10px 25px -5px rgba(21, 150, 0, 0.1), 0 10px 10px -5px rgba(21, 150, 0, 0.04);
        }
    </style>
</head>
<body class="bg-primaryLight">
    <?php include '../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../includes/client_header.php'; ?>

        <main class="p-6 lg:p-8">
                <div class="max-w-2xl mx-auto">
                    <!-- Booking Form Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl">
                        <div class="p-8">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="bg-primary/10 p-3 rounded-full">
                                    <i class="fas fa-calendar-plus text-primary text-xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-accent">Book New Session</h2>
                            </div>

                            <p class="text-gray-600 mb-6">
                                Hello, <span class="font-semibold text-accent"><?= $client_name ?></span>! Let's schedule your session <span class="text-primary">📸</span>
                            </p>

                            <?php if (isset($message)): ?>
                                <div class="animate-fade-in mb-6 p-4 <?= strpos($message, '✅') === 0 ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700' ?> rounded-lg">
                                    <?= $message ?>
                                </div>
                            <?php endif; ?>

                            <form id="bookingForm" onsubmit="return showBookingSummary();">
                                <div>
                                    <label for="session_type" class="block text-sm font-medium text-accent mb-2 flex items-center gap-2">
                                        <i class="fas fa-camera text-primary"></i>
                                        Session Type
                                    </label>
                                    <select
                                        id="session_type"
                                        name="session_type"
                                        class="form-select w-full px-4 py-3 border border-primary/30 rounded-lg focus:border-primary focus:ring-primary transition-all"
                                        required
                                    >
                                        <option value="" disabled selected>Select session type</option>
                                        <option value="Portrait">Portrait</option>
                                        <option value="Event">Event</option>
                                        <option value="Product">Product</option>
                                        <option value="Wedding">Wedding</option>
                                    </select>
                                </div>
                                     <?php $today = date('Y-m-d'); ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                                    <div>
                                        <label for="date" class="block text-sm font-medium text-accent mb-2 flex items-center gap-2">
                                            <i class="far fa-calendar text-primary"></i>
                                            Date
                                        </label>
                                        <input
                                            type="date"
                                            id="date"
                                            name="date"
                                            class="form-input w-full px-4 py-3 border border-primary/30 rounded-lg focus:border-primary focus:ring-primary transition-all"
                                             min="<?= $today ?>"
                                            required />
                                    </div>

                                    <div>
                                        <label for="time" class="block text-sm font-medium text-accent mb-2 flex items-center gap-2">
                                            <i class="far fa-clock text-primary"></i>
                                            Time
                                        </label>
                                        <input
                                            type="time"
                                            id="time"
                                            name="time"
                                            class="form-input w-full px-4 py-3 border border-primary/30 rounded-lg focus:border-primary focus:ring-primary transition-all"
                                            required
                                        />
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="w-full px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-full transition-all duration-300 flex items-center justify-center gap-2 mt-6"
                                >
                                    <i class="fas fa-check"></i>
                                    Review Booking
                                </button>
                            </form>

                            <!-- Booking Summary Confirmation -->
                            <div id="summaryBox" class="hidden mt-8 confirmation-glow border border-green-200 rounded-xl p-6 bg-gradient-to-br from-green-50 to-white">
                                <div class="flex items-start gap-4 mb-5">
                                    <div class="bg-green-100 p-3 rounded-full">
                                        <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800">Confirm Your Booking</h3>
                                        <p class="text-sm text-gray-500">Please verify your session details</p>
                                    </div>
                                </div>
                                
                                <!-- Warning Note -->
                                <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg">
                                    <div class="flex items-center gap-3">
                                        <div class="flex-shrink-0 text-yellow-500">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div class="text-sm text-yellow-700">
                                            Please pay before you book or confirm your booking using the number below
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Details Table -->
                                <div class="border border-gray-100 rounded-lg overflow-hidden mb-6">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <tbody class="bg-white divide-y divide-gray-100">
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-600 w-1/3">Session Type</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 font-medium" id="summaryType"></td>
                                            </tr>
                                            <tr class="bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-600">Date</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700" id="summaryDate"></td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-600">Time</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700" id="summaryTime"></td>
                                            </tr>
                                            <tr class="bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-600">Amount</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">$<span id="summaryAmount"></span></td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-600">Send Payment To</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-primary font-semibold">063 6056774</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Hidden form fields -->
                                <form method="POST" action="booking.php">
                                    <input type="hidden" name="session_type" id="finalSessionType" />
                                    <input type="hidden" name="date" id="finalDate" />
                                    <input type="hidden" name="time" id="finalTime" />
                                    
                                    <div class="flex flex-col sm:flex-row gap-3">
                                        <button 
                                            type="submit" 
                                            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium flex items-center justify-center gap-2 transition-all"
                                        >
                                            <i class="fas fa-check-circle"></i>
                                            Confirm & Book Session
                                        </button>
                                        <button 
                                            type="button" 
                                            onclick="cancelSummary()" 
                                            class="flex-1 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-3 rounded-lg font-medium flex items-center justify-center gap-2 transition-all"
                                        >
                                            <i class="fas fa-times"></i>
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </main>
    </div>

    <script>
        const sessionPrices = {
            "Portrait": 1.5,
            "Event": 4,
            "Product": 10,
            "Wedding": 150
        };

        function showBookingSummary() {
            const type = document.getElementById("session_type").value;
            const date = document.getElementById("date").value;
            const time = document.getElementById("time").value;

            if (!type || !date || !time) return false;

            document.getElementById("summaryType").textContent = type;
            document.getElementById("summaryDate").textContent = date;
            document.getElementById("summaryTime").textContent = time;
            document.getElementById("summaryAmount").textContent = sessionPrices[type] || '0';

            document.getElementById("finalSessionType").value = type;
            document.getElementById("finalDate").value = date;
            document.getElementById("finalTime").value = time;

            document.getElementById("summaryBox").classList.remove("hidden");

            // Scroll to summary for better UX
            document.getElementById("summaryBox").scrollIntoView({behavior: "smooth"});

            // Prevent form submission (we want user to confirm)
            return false;
        }

        function cancelSummary() {
            document.getElementById("summaryBox").classList.add("hidden");
        }
    </script>
</body>
</html>