<?php  
require '../includes/check_client_auth.php';
require '../includes/db.php';

$client_id = $_SESSION['client_id'];

// Retrieve client info
$query = "SELECT name, email FROM clients WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $client = $result->fetch_assoc();
    $client_name = htmlspecialchars($client['name']);
    $client_email = htmlspecialchars($client['email']);
} else {
    $client_name = "Client";
    $client_email = "Not available";
}

// Retrieve booking history
$booking_history_query = "SELECT date, session_type, status, payment_status, note FROM booking WHERE client_id = ? ORDER BY date DESC";
$stmt = $conn->prepare($booking_history_query);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$booking_history_result = $stmt->get_result();

$booking_history = [];
while ($row = $booking_history_result->fetch_assoc()) {
    $booking_history[] = $row;
}

// Dashboard stats
$total_bookings = count($booking_history);
$upcoming_bookings = count(array_filter(
    $booking_history,
    static fn(array $b): bool => in_array(strtolower($b['status'] ?? ''), ['upcoming', 'accepted'], true)
));

// Match gallery logic: count photos linked to this client through sessions/bookings
$photo_count_query = "
    SELECT COUNT(*) AS total_photos
    FROM photos
    INNER JOIN sessions ON photos.session_id = sessions.id
    INNER JOIN booking ON sessions.booking_id = booking.id
    WHERE booking.client_id = ?
";
$stmt = $conn->prepare($photo_count_query);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$photo_count_result = $stmt->get_result();
$total_photos = (int) ($photo_count_result->fetch_assoc()['total_photos'] ?? 0);

$stmt->close();

// Helper function for badge color
// For booking status
function bookingBadgeClass($status) {
    $status = strtolower($status);
    return match($status) {
        'completed' => 'badge-completed',
        'accepted' => 'badge-accepted',
        'rejected' => 'badge-rejected',
        'upcoming' => 'badge-upcoming',
        default => 'badge-default',
    };
}

// For payment status
function paymentBadgeClass($payment_status) {
    switch (strtolower($payment_status)) {
        case 'paid': return 'green-500';
        case 'pending': return 'yellow-500';
        case 'failed': return 'red-500';
        case 'confirmed': return 'blue-600';
        case 'completed': return 'green-600';
        case 'cancelled': return 'red-600';
        default: return 'gray-400';
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0c1a64a.js" crossorigin="anonymous"></script>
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
                        background: '#F9F5F0',
                        completed: '#FF8000',
                        accepted: '#0055FF',
                        rejected: '#dc3545',
                        upcoming: '#17a2b8',
                        default: '#6c757d',
                        badgeCompleted: '#FF8000',
                        badgeAccepted: '#0055FF',
                        badgeRejected: '#dc3545',
                        badgeUpcoming: '#17a2b8',
                        badgeDefault: '#6c757d'
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'fade-scale': 'fadeScaleIn 0.6s forwards',
                        'gradient-x': 'gradientX 3s ease infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        fadeScaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.85)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        },
                        gradientX: {
                            '0%, 100%': {
                                'background-size': '200% 200%',
                                'background-position': 'left center'
                            },
                            '50%': {
                                'background-size': '200% 200%',
                                'background-position': 'right center'
                            }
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
        
        .gradient-card {
            background: linear-gradient(135deg, rgba(255,128,0,0.05) 0%, rgba(0,85,255,0.05) 100%);
        }
        
        .badge {
            animation: fadeScaleIn 0.6s forwards;
        }
        
        .badge[data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: #22223B;
            color: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 1;
            transition: opacity 0.3s ease;
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        
        .badge[data-tooltip]:hover::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #22223B;
            z-index: 10;
        }
        
        .table-row-hover:hover {
            background-color: rgba(0, 85, 255, 0.03);
        }
        
        .border-gradient {
            border-image: linear-gradient(to right, #FF8000, #0055FF);
            border-image-slice: 1;
        }
        
        .shadow-soft {
            box-shadow: 0 4px 20px -2px rgba(34, 34, 59, 0.05);
        }
        
        .transition-smooth {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
    </style>
</head>
<body class="bg-background">
   
    <?php include '../includes/client_sidebar.php'; ?>
    <div class="client-content-area">
        <?php include '../includes/client_header.php'; ?>

        <main class="p-6 lg:p-8 transition-smooth">
                <div class="max-w-7xl mx-auto">
                    <!-- Welcome Section -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-3xl lg:text-4xl font-bold text-accent mb-2">Welcome back, <span class="text-primary"><?php echo $client_name; ?></span>!</h1>
                                <p class="text-gray-600"><i class="fas fa-envelope text-secondary mr-2"></i><strong>Email:</strong> <?php echo $client_email; ?></p>
                            </div>
                            <div class="hidden md:block">
                               
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <!-- Upcoming Bookings Card -->
                        <div class="bg-white rounded-xl shadow-soft p-6 border-t-4 border-secondary gradient-card hover:shadow-md transition-smooth">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="w-12 h-12 rounded-full bg-secondary/10 text-secondary flex items-center justify-center mb-4">
                                        <i class="fas fa-calendar-check text-xl"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-600">Upcoming Bookings</h3>
                                    <p class="text-3xl font-bold text-accent mt-2">
                                        <?php echo $upcoming_bookings; ?>
                                    </p>
                                </div>
                                <div class="text-green-500 text-sm font-medium">
                                    <i class="fas fa-arrow-up mr-1"></i> 12% from last month
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gallery Photos Card -->
                        <div class="bg-white rounded-xl shadow-soft p-6 border-t-4 border-primary gradient-card hover:shadow-md transition-smooth">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-4">
                                        <i class="fas fa-camera-retro text-xl"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-600">Total Photos in Gallery</h3>
                                    <p class="text-3xl font-bold text-accent mt-2">
                                        <?php echo $total_photos; ?>
                                    </p>
                                </div>
                                <a href="gallery.php" class="text-primary text-sm font-medium flex items-center">
                                    View Gallery <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Total Bookings Card -->
                        <div class="bg-white rounded-xl shadow-soft p-6 border-t-4 border-accent gradient-card hover:shadow-md transition-smooth">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="w-12 h-12 rounded-full bg-accent/10 text-accent flex items-center justify-center mb-4">
                                        <i class="fas fa-list-check text-xl"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-600">Total Bookings</h3>
                                    <p class="text-3xl font-bold text-accent mt-2">
                                        <?php echo $total_bookings; ?>
                                    </p>
                                </div>
                                <div class="text-xs font-medium px-2 py-1 rounded-full bg-accent/10 text-accent">
                                    Last 12 months
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Booking History Section -->
                    <div class="bg-white rounded-xl shadow-soft overflow-hidden border border-gray-100">
                        <div class="p-6 pb-4 border-b border-gray-100">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <h2 class="text-2xl font-semibold text-accent">Your Booking History</h2>
                                    <p class="text-gray-500 text-sm">Recent bookings and their status</p>
                                </div>
                                <div class="relative w-full md:w-auto">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="searchBar" 
                                        class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-smooth" 
                                        placeholder="Search bookings..."
                                        onkeyup="searchBookings()"
                                        aria-label="Search bookings"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table id="bookingTable" class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <span>Date</span>
                                                <i class="fas fa-sort ml-1 text-xs text-gray-400"></i>
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session Type</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    <?php if (empty($booking_history)): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                            No bookings yet. <a href="booking.php" class="text-primary font-medium hover:underline">Book a session</a> to get started.
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach($booking_history as $booking):
                                        $status = $booking['status'];
                                        $payment_status = $booking['payment_status'] ?? 'pending';
                                        $badge_class = strtolower($status);
                                        $payment_badge_class = paymentBadgeClass($payment_status);
                                    ?>
                                    <tr class="table-row-hover animate-fade-in">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                <i class="far fa-calendar-alt text-secondary mr-2"></i>
                                                <?php echo htmlspecialchars($booking['date']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-800 font-medium">
                                                <?php echo htmlspecialchars($booking['session_type']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span 
                                                class="badge px-3 py-1 rounded-full text-xs font-semibold text-white bg-badge<?php echo ucfirst($badge_class); ?>" 
                                                data-tooltip="Booking status"
                                            >
                                                <i class="fas 
                                                    <?php echo $badge_class === 'accepted' ? 'fa-check-circle' : 
                                                          ($badge_class === 'completed' ? 'fa-check' : 
                                                          ($badge_class === 'rejected' ? 'fa-times-circle' : 'fa-clock')); ?> 
                                                    mr-1"
                                                ></i>
                                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span 
                                                class="badge px-3 py-1 rounded-full text-xs font-semibold text-white bg-<?php echo $payment_badge_class; ?>" 
                                                data-tooltip="Payment status"
                                            >
                                                <i class="fas 
                                                    <?php echo strtolower($payment_status) === 'paid' ? 'fa-check-circle' : 
                                                          (strtolower($payment_status) === 'pending' ? 'fa-clock' : 
                                                          (strtolower($payment_status) === 'failed' ? 'fa-exclamation-circle' : 'fa-info-circle')); ?> 
                                                    mr-1"
                                                ></i>
                                                <?php echo htmlspecialchars(ucfirst($payment_status)); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-600 overflow-hidden overflow-ellipsis max-w-xs">
                                                <?php echo htmlspecialchars($booking['note'] ?? 'No notes'); ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </main>
    </div>

    <script>
        function searchBookings() {
            const input = document.getElementById('searchBar').value.toLowerCase();
            const rows = document.querySelectorAll('#bookingTable tbody tr');
            rows.forEach(row => {
                const match = Array.from(row.cells).some(cell => 
                     cell.textContent.toLowerCase().includes(input)
                );
                row.style.display = match ? '' : 'none';
            });
        }
        
        // Add active class to current page in navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>