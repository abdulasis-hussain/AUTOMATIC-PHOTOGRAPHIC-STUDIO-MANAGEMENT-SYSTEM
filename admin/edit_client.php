<?php 
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Client ID not provided.");
}

$client_id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));

    $update = "UPDATE clients SET name='$name', email='$email', phone='$phone' WHERE id=$client_id";
    if ($conn->query($update)) {
        header("Location: manage_clients.php");
        exit();
    } else {
        $error = "Failed to update client.";
    }
}

$query = "SELECT * FROM clients WHERE id = $client_id";
$result = $conn->query($query);
if ($result->num_rows === 0) {
    die("Client not found.");
}

$client = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Client | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #FF8000;
            --secondary: #0055FF;
            --light: #F2E9E4;
            --dark: #22223B;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 128, 0, 0.05) 0%, rgba(255, 128, 0, 0.05) 90%),
                radial-gradient(circle at 90% 80%, rgba(0, 85, 255, 0.05) 0%, rgba(0, 85, 255, 0.05) 90%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            box-shadow: 
                0 10px 25px rgba(0, 0, 0, 0.05),
                0 5px 10px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .input-field {
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.9);
        }

        .input-field:focus {
            box-shadow: 0 0 0 3px rgba(255, 128, 0, 0.2);
        }

        .btn-primary {
            background-image: linear-gradient(to right, var(--primary), #FF9E40);
            box-shadow: 0 4px 15px rgba(255, 128, 0, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-image: linear-gradient(to right, var(--secondary), #3D7BFF);
            box-shadow: 0 4px 15px rgba(0, 85, 255, 0.3);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-image: linear-gradient(to right, var(--secondary), #3D7BFF);
            box-shadow: 0 4px 15px rgba(0, 85, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-image: linear-gradient(to right, #3a3e59, #4E4F6E);
            transform: translateY(-2px);
        }

        .floating-label {
            transition: all 0.2s ease;
            transform-origin: left top;
        }

        .input-field:focus + .floating-label,
        .input-field:not(:placeholder-shown) + .floating-label {
            transform: translateY(-1.25rem) scale(0.85);
            color: var(--primary);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 md:p-8">
   <?php include '../includes/admin_sidebar.php'; ?>
<?php include '../includes/admin_header.php'; ?>
 

    <div class="glass-card w-full max-w-2xl p-8 space-y-8 mt-16 md:mt-0 md:ml-64">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-[var(--primary)] to-[#FF9E40] shadow-lg">
                <i class="fas fa-user-edit text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-[var(--primary)]">Edit Client Information</h2>
            <p class="text-[var(--secondary)] opacity-90">Update the client details below</p>
        </div>

        <!-- Error message (simulated) -->
        <div class="bg-red-50 border-l-4 border-red-500 p-4 hidden">
            <div class="flex items-center">
                <div class="flex-shrink-0 text-red-500">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">This is a simulated error message</p>
                </div>
            </div>
        </div>

        <form method="post" class="space-y-6">
    <div class="relative">
        <input type="text" name="name" required placeholder=" "
            value="<?php echo htmlspecialchars($client['name']); ?>"
            class="input-field w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-[var(--primary)] focus:ring-0 peer">
        <label class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none peer-focus:text-[var(--primary)]">
            Full Name
        </label>
        <div class="absolute right-3 top-3 text-gray-400">
            <i class="fas fa-user"></i>
        </div>
    </div>

    <div class="relative">
        <input type="email" name="email" required placeholder=" "
            value="<?php echo htmlspecialchars($client['email']); ?>"
            class="input-field w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-[var(--primary)] focus:ring-0 peer">
        <label class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none peer-focus:text-[var(--primary)]">
            Email Address
        </label>
        <div class="absolute right-3 top-3 text-gray-400">
            <i class="fas fa-envelope"></i>
        </div>
    </div>

    <div class="relative">
        <input type="text" name="phone" required placeholder=" "
            value="<?php echo htmlspecialchars($client['phone']); ?>"
            class="input-field w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-[var(--primary)] focus:ring-0 peer">
        <label class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none peer-focus:text-[var(--primary)]">
            Phone Number
        </label>
        <div class="absolute right-3 top-3 text-gray-400">
            <i class="fas fa-phone"></i>
        </div>
    </div>

    <div class="pt-2">
        <button type="submit" class="btn-primary w-full text-white py-3.5 rounded-lg font-medium">
            <i class="fas fa-save mr-2"></i> Update Client
        </button>
    </div>
</form>


        <div class="pt-2 text-center">
            <a href="manage_clients.php" class="btn-secondary inline-flex items-center justify-center gap-2 text-white px-6 py-3 rounded-lg font-medium">
                <i class="fas fa-arrow-left"></i> Back to Clients
            </a>
        </div>
    </div>

    <script>
        // Simple animation on load
        document.addEventListener('DOMContentLoaded', () => {
            const card = document.querySelector('.glass-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>