<?php 
require '../includes/db.php';
require '../includes/check_admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['id']);
    $note = trim($_POST['note']);

    // Step 1: Update booking status to 'Rejected' and add note
    $stmt = $conn->prepare("UPDATE booking SET status = 'Rejected', note = ? WHERE id = ?");
    $stmt->bind_param("si", $note, $booking_id);
    $stmt->execute();
    $stmt->close();

    // Step 2: Update payment_status to 'Failed'
    $stmt = $conn->prepare("UPDATE booking SET payment_status = 'Failed' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->close();

    // ✅ Step 3: Delete the session if it exists for this booking
    $stmt = $conn->prepare("DELETE FROM sessions WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_bookings.php");
    exit();
}

if (isset($_GET['id'])) {
    $session_id = intval($_GET['id']);
} else {
    header("Location: manage_bookings.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reject Booking | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
        
        textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 128, 0, 0.2);
        }
    </style>
</head>
<body class="bg-primaryLight min-h-screen flex items-center justify-center px-4">
    <div class="animate-fade-in bg-white rounded-2xl shadow-xl overflow-hidden w-full max-w-md">
        <div class="bg-primary py-4 px-6">
            <div class="flex items-center gap-3">
                <div class="bg-white p-2 rounded-full">
                    <i class="fas fa-times-circle text-primary text-xl"></i>
                </div>
                <h2 class="text-white text-xl font-bold">Reject Booking</h2>
            </div>
        </div>
        
        <div class="px-6 pt-4 pb-6">
            <p class="text-accent mb-4">Please specify why you're rejecting this booking request. Your feedback will be sent to the client.</p>
            
            <form method="POST" action="reject_booking.php" class="space-y-4">
                <input type="hidden" name="id" value="<?= htmlspecialchars($session_id) ?>">
                
                <div>
                    <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Reason for Rejection <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <textarea 
                            name="note" 
                            id="note" 
                            required 
                            placeholder="Enter your reason here (e.g., date unavailable, special requirements we can't accommodate)..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-primary transition duration-200"
                            rows="4"
                        ></textarea>
                        <div class="absolute right-3 bottom-3 text-gray-400">
                            <i class="fas fa-comment-alt"></i>
                        </div>
                    </div>
                </div>
                
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-primaryDark to-primary hover:from-primary hover:to-primaryDark text-white font-semibold py-3 px-4 rounded-lg transition duration-200 transform hover:-translate-y-0.5 hover:shadow-lg active:translate-y-0"
                    >
                        <i class="fas fa-times"></i>
                        Reject Booking
                    </button>
                </div>
            </form>
        </div>
        
        
    </div>
</body>
</html>
