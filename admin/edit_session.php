<?php 
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['session_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE sessions SET session_date = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $date, $status, $id);
    $stmt->execute();

    header("Location: manage_sessions.php");
    exit();
}

$query = "SELECT * FROM sessions WHERE id = $id";
$result = $conn->query($query);
$session = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Session | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
        /* Your existing styles here */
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
        .select-field {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23FF8000' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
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
        .not-found {
            background-image: linear-gradient(135deg, var(--primary), #FF9E40);
            box-shadow: 0 4px 15px rgba(255, 128, 0, 0.3);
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
    <!-- Simulated includes -->
 <?php include '../includes/admin_sidebar.php'; ?>
<?php include '../includes/admin_header.php'; ?>

    <div class="glass-card w-full max-w-2xl p-8 space-y-8 mt-16 md:mt-0 md:ml-64">
        <div class="text-center space-y-4">
            <div
              class="inline-flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-[var(--primary)] to-[#FF9E40] shadow-lg"
            >
                <i class="fas fa-calendar-edit text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-[var(--primary)]">
                Edit Session Details
            </h2>
            <p class="text-[var(--secondary)] opacity-90">Update the session information below</p>
        </div>

        <?php if ($session): ?>
        <!-- Session Form -->
        <div id="session-form">
            <form method="post" class="space-y-6">
                <div class="relative">
                    <input
                        type="date"
                        id="session_date"
                        name="session_date"
                        required
                        value="<?= htmlspecialchars($session['session_date']) ?>"
                        class="input-field w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-[var(--primary)] focus:ring-0 peer select-field"
                    />
                    <label
                        for="session_date"
                        class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none peer-focus:text-[var(--primary)]"
                        >Session Date</label
                    >
                    <div class="absolute right-3 top-3 text-gray-400">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>

                <div class="relative">
                    <select
                        id="status"
                        name="status"
                        class="input-field w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-[var(--primary)] focus:ring-0 peer select-field"
                    >
                        <option value="Scheduled" <?= $session['status'] === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                        <option value="Completed" <?= $session['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Cancelled" <?= $session['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <label
                        for="status"
                        class="floating-label absolute left-4 top-3 text-gray-500 pointer-events-none peer-focus:text-[var(--primary)]"
                        >Status</label
                    >
                    <div class="absolute right-3 top-3 text-gray-400">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="btn-primary w-full text-white py-3.5 rounded-lg font-medium"
                    >
                        <i class="fas fa-save mr-2"></i> Update Session
                    </button>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div
            id="not-found"
            class="not-found text-center p-5 rounded-xl text-white font-medium"
        >
            <i class="fas fa-exclamation-triangle mr-2"></i> Session not found
        </div>
        <?php endif; ?>

        <!-- Back Button -->
        <div class="pt-2 text-center">
            <a
                href="manage_sessions.php"
                class="inline-flex items-center justify-center gap-2 bg-[var(--secondary)] hover:bg-[#3a3e59] text-white px-6 py-3 rounded-lg font-medium transition-all duration-200"
                ><i class="fas fa-arrow-left"></i> Back to Sessions</a
            >
        </div>
    </div>

    <script>
        // Simple animation on load
        document.addEventListener("DOMContentLoaded", () => {
            const card = document.querySelector(".glass-card");
            card.style.opacity = "0";
            card.style.transform = "translateY(20px)";

            setTimeout(() => {
                card.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                card.style.opacity = "1";
                card.style.transform = "translateY(0)";
            }, 100);

            // Simulate session not found scenario
            // document.getElementById('session-form').classList.add('hidden');
            // document.getElementById('not-found').classList.remove('hidden');
        });
    </script>
</body>
</html>
