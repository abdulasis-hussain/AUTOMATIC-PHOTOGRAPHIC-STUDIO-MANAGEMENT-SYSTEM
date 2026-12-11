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
    <title>View Client | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
       :root { 
    --primary: #FF8000;       /* primary orange */
    --secondary: #0055FF;     /* complementary blue */
    --light: #F2E9E4;
    --dark: #22223B;
    --accent: #0055FF;        /* use complementary blue for accents */
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--light);
    color: var(--dark);
}

.glass-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 18px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
}

.fade-in {
    animation: fadeIn 0.6s ease-out forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.info-item {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-left: 4px solid transparent;
}

.info-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.04);
    border-left-color: var(--primary);
}

.detail-icon {
    background-color: rgba(255, 128, 0, 0.08); /* lighten primary with opacity */
    border-radius: 12px;
    padding: 0.75rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.back-btn {
    transition: all 0.3s ease;
}

.back-btn:hover {
    transform: translateX(-4px);
}

.client-avatar {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    box-shadow: 0 4px 20px rgba(255, 128, 0, 0.15); /* shadow with primary color */
}

    </style>
</head>
<body class="min-h-screen bg-[var(--light)]">
    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>
    
    <div class="ml-0 md:ml-64 pt-20 px-4 pb-8">
        <div class="max-w-2xl mx-auto glass-card p-8 fade-in">
            <!-- Header -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="detail-icon mr-4">
                        <i class="fas fa-id-card text-[var(--primary)] text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-[var(--primary)]">Client Details</h1>
                        <p class="text-[var(--secondary)] mt-1">Full information of the selected client</p>
                    </div>
                </div>
                <div class="client-avatar w-14 h-14 rounded-full flex items-center justify-center text-white text-xl">
                    <i class="fas fa-user"></i>
                </div>
            </div>
            
            <!-- Client Info -->
            <div class="space-y-6">
                <div class="info-item p-6 rounded-xl bg-white border border-[#E5E0DD]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Info -->
                        <div>
                            <div class="flex items-center text-[var(--dark)] mb-4">
                                <i class="fas fa-user-tag text-[var(--secondary)] mr-3"></i>
                                <h3 class="font-semibold">Personal Information</h3>
                            </div>
                            
                            <div class="pl-9 space-y-4">
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Full Name</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($client['name']) ?></p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Email Address</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($client['email']) ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Info -->
                        <div>
                            <div class="flex items-center text-[var(--dark)] mb-4">
                                <i class="fas fa-address-book text-[var(--secondary)] mr-3"></i>
                                <h3 class="font-semibold">Contact Information</h3>
                            </div>
                            
                            <div class="pl-9 space-y-4">
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Phone Number</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($client['phone']) ?></p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Registration Date</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($client['registered_at']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-center pt-4">
                    <a href="manage_clients.php" class="back-btn flex items-center text-[var(--primary)] hover:text-[var(--secondary)] transition-colors font-medium">
                        <i class="fas fa-arrow-left mr-3"></i> Back to Clients
                    </a>
                    
                
                </div>
            </div>
        </div>
    </div>

</body>
</html>