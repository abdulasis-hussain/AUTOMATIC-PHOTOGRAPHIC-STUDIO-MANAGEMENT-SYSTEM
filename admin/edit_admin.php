<?php  
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Admin ID not provided.");
}

$admin_id = intval($_GET['id']);
$error = '';
$success = '';

// Fetch current admin data
$query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$query->bind_param("i", $admin_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("Admin not found.");
}

$admin = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $new_password = trim($_POST['password']);

    // Validate phone duplication
    $checkPhone = $conn->prepare("SELECT id FROM admins WHERE phone = ? AND id != ?");
    $checkPhone->bind_param("si", $phone, $admin_id);
    $checkPhone->execute();
    $checkPhone->store_result();

    if ($checkPhone->num_rows > 0) {
        $error = "Phone number already in use by another admin.";
    } else {
        // Update logic
        if (!empty($new_password)) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET username = ?, phone = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $phone, $hashedPassword, $admin_id);
        } else {
            $stmt = $conn->prepare("UPDATE admins SET username = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $phone, $admin_id);
        }

        if ($stmt->execute()) {
            header("Location: manage_users.php");
            exit();
        } else {
            $error = "Failed to update admin. Please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Admin | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
        :root { 
    --primary: #FF8000;       /* primary orange */
    --secondary: #0055FF;     /* complementary blue */
    --light: #F2E9E4;         /* keep soft light background */
    --dark: #22223B;          /* keep dark text */
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--light);
    color: var(--dark);
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 128, 0, 0.2); /* subtle primary border */
}

input, button {
    outline: none;
}

/* Example usage to reflect your color scheme */

button {
    background-color: var(--primary);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: var(--secondary);
}

input:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 6px var(--secondary);
}

    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10">

<?php include '../includes/admin_sidebar.php'; ?>
<?php include '../includes/admin_header.php'; ?>

    <div class="glass-card w-full max-w-xl p-8 space-y-6">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-[var(--primary)]">Edit Admin Account</h2>
            <p class="text-[var(--secondary)] mt-1">Update admin credentials below</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="text-red-600 text-center font-medium"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
    <div>
        <label class="block mb-1 font-medium">Username:</label>
        <input type="text" name="username" required
               value="<?= htmlspecialchars($admin['username']) ?>"
               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]">
    </div>

    <div>
        <label class="block mb-1 font-medium">Phone Number:</label>
        <input type="text" name="phone" required
               value="<?= htmlspecialchars($admin['phone']) ?>"
               pattern="[\d\s\-\+\(\)]{7,}" title="Enter a valid phone number"
               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]">
    </div>

    <div>
        <label class="block mb-1 font-medium">New Password: <span class="text-sm text-gray-500">(leave blank to keep current)</span></label>
        <input type="password" name="password"
               placeholder="Enter new password"
               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]">
    </div>

    <button type="submit"
        class="w-full bg-[var(--primary)] hover:bg-[#3a3e59] text-white py-3 rounded-md transition-all duration-200">
        Update Admin
    </button>
</form>


        <!-- Back Button -->
        <div class="pt-4">
            <a href="manage_users.php" 
               class="inline-flex items-center gap-2 bg-[var(--primary)] hover:bg-[#3a3e59] text-white px-6 py-3 rounded-lg transition-all duration-200">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
