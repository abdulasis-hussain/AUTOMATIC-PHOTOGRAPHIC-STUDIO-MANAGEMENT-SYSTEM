<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = $_POST['client_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $session_type = $_POST['session_type'];
    $status = 'Upcoming';

    $stmt = $conn->prepare("INSERT INTO booking (client_id, date, time, session_type, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $client_id, $date, $time, $session_type, $status);

    if ($stmt->execute()) {
        header("Location: manage_bookings.php?msg=added");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Get clients
$clients = $conn->query("SELECT id, name FROM clients");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .form-input:focus {
            border-color: #FF8000;
            box-shadow: 0 0 0 3px rgba(255, 128, 0, 0.2);
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-[#fff8f2] text-[#22223B] min-h-screen">
    <!-- Include your PHP files here -->
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="animate-fade-in">
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                    <p class="font-bold">Error</p>
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#FF8000] to-[#cc6600] p-6">
                    <h1 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-calendar-plus mr-3"></i>
                        New Booking
                    </h1>
                </div>
                
                <form method="POST" class="p-6 space-y-6">
                    <div class="space-y-2">
                        <label for="client_id" class="block text-sm font-medium text-gray-700 flex items-center">
                            <i class="fas fa-user mr-2 text-[#FF8000]"></i>
                            Client
                        </label>
                        <div class="relative">
                            <select name="client_id" required 
                                    class="form-input w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF8000] focus:border-transparent transition duration-200">
                                <option value="">-- Select Client --</option>
                                <?php while ($row = $clients->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="date" class="block text-sm font-medium text-gray-700 flex items-center">
                                <i class="fas fa-calendar-day mr-2 text-[#FF8000]"></i>
                                Date
                            </label>
                            <div class="relative">
                                <input type="date" name="date" required 
                                       class="form-input w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF8000] focus:border-transparent transition duration-200">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-calendar text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="time" class="block text-sm font-medium text-gray-700 flex items-center">
                                <i class="fas fa-clock mr-2 text-[#FF8000]"></i>
                                Time
                            </label>
                            <div class="relative">
                                <input type="time" name="time" required 
                                       class="form-input w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF8000] focus:border-transparent transition duration-200">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-clock text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <<!-- Replace your session_type field with: -->
<div class="space-y-2">
    <label for="session_type" class="block text-sm font-medium text-gray-700 flex items-center">
        <i class="fas fa-camera mr-2 text-[#FF8000]"></i>
        Session Type
    </label>
    <div class="relative">
        <select id="session_type" name="session_type" required
            class="form-input w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF8000] focus:border-transparent transition duration-200 appearance-none">
            <option value="" disabled selected>-- Select Session Type --</option>
            <option value="Portrait">Portrait</option>
            <option value="Event">Event</option>
            <option value="Product">Product</option>
            <option value="Wedding">Wedding</option>
        </select>
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <i class="fas fa-chevron-down text-gray-400"></i>
        </div>
    </div>
</div>


                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full md:w-auto bg-gradient-to-r from-[#FF8000] to-[#cc6600] hover:from-[#cc6600] hover:to-[#FF8000] text-white font-semibold py-3 px-8 rounded-lg shadow-md hover:shadow-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-[#FF8000] focus:ring-opacity-50 flex items-center justify-center">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Add Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            const icon = this.parentElement.querySelector('i');
            if(icon){
                icon.classList.add('text-[#FF8000]');
                icon.classList.remove('text-gray-400');
            }
        });
        input.addEventListener('blur', function() {
            const icon = this.parentElement.querySelector('i');
            if(icon){
                icon.classList.remove('text-[#FF8000]');
                icon.classList.add('text-gray-400');
            }
        });
    });
});
</script>

</body>
</html>
