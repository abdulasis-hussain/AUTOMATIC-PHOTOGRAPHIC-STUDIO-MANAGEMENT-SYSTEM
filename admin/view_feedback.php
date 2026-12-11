<?php  
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Feedback ID not provided.");
}

$feedback_id = intval($_GET['id']);

$query = "
    SELECT f.*, c.name AS client_name, c.email AS client_email 
    FROM feedback f
    LEFT JOIN clients c ON f.client_id = c.id 
    WHERE f.id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $feedback_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Feedback not found.");
}

$feedback = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Feedback | Galol Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #FF8000;       /* changed from #4A4E69 */
            --secondary: #0055FF;     /* changed from #9A8C98 */
            --light: #F2E9E4;         /* kept as is */
            --dark: #22223B;          /* kept as is */
            --accent: #0055FF;        /* replaced --accent color with complementary */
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
        
        .feedback-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid transparent;
        }
        
        .feedback-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.04);
            border-left-color: var(--primary);
        }
        
        .detail-icon {
            background-color: rgba(255, 128, 0, 0.12); /* lighter primary */
            border-radius: 12px;
            padding: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .back-btn {
            transition: all 0.3s ease;
            color: var(--primary);
        }
        
        .back-btn:hover {
            color: var(--secondary);
            transform: translateX(-4px);
        }
        
        .feedback-avatar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 20px rgba(255, 128, 0, 0.3);
        }
        
        .feedback-content {
            background-color: rgba(255, 128, 0, 0.1);
            border-left: 4px solid var(--accent);
        }
        
        /* Text colors replaced */
        h1, h3 {
            color: var(--primary);
        }

        p, span {
            color: var(--secondary);
        }

        /* Override icons colors */
        .detail-icon i,
        .feedback-card .fa-user-tag,
        .feedback-card .fa-info-circle,
        .feedback-card .fa-comment-alt {
            color: var(--secondary);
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
                        <i class="fas fa-comment-dots text-[var(--primary)] text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-[var(--primary)]">Feedback Details</h1>
                        <p class="text-[var(--secondary)] mt-1">Submitted feedback by the client</p>
                    </div>
                </div>
                <div class="feedback-avatar w-14 h-14 rounded-full flex items-center justify-center text-white text-xl">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            
            <!-- Feedback Info -->
            <div class="space-y-6">
                <div class="feedback-card p-6 rounded-xl bg-white border border-[#E5E0DD]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Client Info -->
                        <div>
                            <div class="flex items-center text-[var(--dark)] mb-4">
                                <i class="fas fa-user-tag text-[var(--secondary)] mr-3"></i>
                                <h3 class="font-semibold">Client Information</h3>
                            </div>
                            
                            <div class="pl-9 space-y-4">
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Client Name</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($feedback['client_name'] ?? 'Unknown') ?></p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Email Address</p>
                                    <p class="text-[var(--primary)] font-medium"><?= htmlspecialchars($feedback['client_email'] ?? 'N/A') ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Feedback Meta -->
                        <div>
                            <div class="flex items-center text-[var(--dark)] mb-4">
                                <i class="fas fa-info-circle text-[var(--secondary)] mr-3"></i>
                                <h3 class="font-semibold">Feedback Details</h3>
                            </div>
                            
                            <div class="pl-9 space-y-4">
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Rating</p>
                                    <div class="flex items-center">
                                        <span class="text-yellow-500 text-lg"><?= str_repeat('★', $feedback['rating']) ?></span>
                                        <span class="text-gray-300 text-lg"><?= str_repeat('★', 5 - $feedback['rating']) ?></span>
                                        <span class="ml-2 text-sm text-[var(--primary)] font-medium">(<?= $feedback['rating'] ?>/5)</span>
                                    </div>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-[var(--secondary)] mb-1">Submitted Date</p>
                                    <p class="text-[var(--primary)] font-medium"><?= date("F j, Y, g:i a", strtotime($feedback['submitted_at'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Feedback Content -->
                <div class="feedback-card p-6 rounded-xl bg-white border border-[#E5E0DD]">
                    <div class="flex items-center text-[var(--dark)] mb-4">
                        <i class="fas fa-comment-alt text-[var(--secondary)] mr-3"></i>
                        <h3 class="font-semibold">Feedback Content</h3>
                    </div>
                    
                    <div class="feedback-content pl-9 p-4 rounded-lg mt-2">
                        <p class="text-[var(--dark)] whitespace-pre-line"><?= nl2br(htmlspecialchars($feedback['feedback'])) ?></p>
                    </div>
                </div>
                
                <!-- Additional Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-center pt-4">
                    <a href="manage_feedback.php" class="back-btn flex items-center transition-colors font-medium">
                        <i class="fas fa-arrow-left mr-3"></i> Back to Feedback
                    </a>
                    
                  
                </div>
            </div>
        </div>
    </div>
    
   
</body>
</html>
