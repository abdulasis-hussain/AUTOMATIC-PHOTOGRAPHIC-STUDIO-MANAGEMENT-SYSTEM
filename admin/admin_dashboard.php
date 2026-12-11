<?php 
require '../includes/db.php';
require '../includes/check_admin_auth.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Date calculations
$currentMonth = (int) date('m');
$lastMonth = (int) date('m', strtotime('-1 month'));
$currentYear = (int) date('Y');
$lastMonthYear = (int) date('Y', strtotime('-1 month'));

// Date column per table (schema does not use a single created_at column)
$tableDateColumns = [
    'clients'  => 'registered_at',
    'booking'  => 'date',
    'sessions' => 'session_date',
    'photos'   => 'uploaded_at',
];

function getMonthlyCount(mysqli $conn, string $table, int $month, int $year, array $tableDateColumns): int
{
    if (!isset($tableDateColumns[$table])) {
        return 0;
    }
    $dateCol = $tableDateColumns[$table];
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM `$table` WHERE MONTH(`$dateCol`) = ? AND YEAR(`$dateCol`) = ?");
    $stmt->bind_param('ii', $month, $year);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int) ($result['count'] ?? 0);
}

// Total counts
$totalClients = $conn->query("SELECT COUNT(*) AS count FROM clients")->fetch_assoc()['count'];
$totalBookings = $conn->query("SELECT COUNT(*) AS count FROM booking")->fetch_assoc()['count'];
$totalSessions = $conn->query("SELECT COUNT(*) AS count FROM sessions")->fetch_assoc()['count'];
$photosUploaded = $conn->query("SELECT COUNT(*) AS count FROM photos")->fetch_assoc()['count'];

// Trends
$metrics = ['clients', 'booking', 'sessions', 'photos'];
$trends = [];
foreach ($metrics as $metric) {
    $table = $metric === 'photos' ? 'photos' : $metric;
    $current = getMonthlyCount($conn, $table, $currentMonth, $currentYear, $tableDateColumns);
    $last = getMonthlyCount($conn, $table, $lastMonth, $lastMonthYear, $tableDateColumns);
    $trend = $last > 0 ? round((($current - $last) / $last) * 100) : ($current > 0 ? 100 : 0);
    $trends[$metric] = $trend;
}

// Line chart data
function getLast6MonthsData(mysqli $conn, string $table, array $tableDateColumns): array
{
    if (!isset($tableDateColumns[$table])) {
        return array_fill(0, 6, 0);
    }
    $dateCol = $tableDateColumns[$table];
    $data = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = date('Y-m', strtotime("-$i months"));
        [$y, $m] = explode('-', $date);
        $month = (int) $m;
        $year = (int) $y;
        $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM `$table` WHERE MONTH(`$dateCol`) = ? AND YEAR(`$dateCol`) = ?");
        $stmt->bind_param('ii', $month, $year);
        $stmt->execute();
        $count = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        $data[] = (int) $count;
    }
    return $data;
}

$monthsLabels = [];
for ($i = 5; $i >= 0; $i--) {
    $monthsLabels[] = date('M', strtotime("-$i months"));
}
$clientsData = getLast6MonthsData($conn, 'clients', $tableDateColumns);
$bookingsData = getLast6MonthsData($conn, 'booking', $tableDateColumns);
$sessionsData = getLast6MonthsData($conn, 'sessions', $tableDateColumns);
$photosData = getLast6MonthsData($conn, 'photos', $tableDateColumns);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Galol Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://kit.fontawesome.com/a2e0c1a64a.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                    },
                    keyframes: {
                        fadeUp: {
                            'from': { opacity: '0', transform: 'translateY(30px)' },
                            'to': { opacity: '1', transform: 'translateY(0)' },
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
        
        .card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .chart-container {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .trend-up {
            color: #10B981;
        }
        
        .trend-down {
            color: #EF4444;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <?php include '../includes/admin_sidebar.php'; ?>
        <div class="flex-1">
            <?php include '../includes/admin_header.php'; ?>
            
            <main class="p-6">
                <div class="max-w-7xl mx-auto">
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-accent">Admin Dashboard</h1>
                        <p class="text-gray-600 mt-2">Overview of studio performance and trends over time.</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <?php
                        $cards = [
                            ['Clients', $totalClients, $trends['clients'], 'fa-user-friends'],
                            ['Bookings', $totalBookings, $trends['booking'], 'fa-calendar-check'],
                            ['Sessions', $totalSessions, $trends['sessions'], 'fa-camera-retro'],
                            ['Photos Uploaded', $photosUploaded, $trends['photos'], 'fa-images']
                        ];
                        $i = 1;
                        foreach ($cards as [$title, $count, $trend, $icon]) {
                            $trendIcon = $trend >= 0 ? '▲' : '▼';
                            $trendClass = $trend >= 0 ? 'trend-up' : 'trend-down';
                            echo "
                            <div class='card bg-white rounded-xl p-6 shadow-sm animate-fade-up animation-delay-[$i]00ms'>
                                <div class='flex items-center justify-between'>
                                    <div>
                                        <p class='text-sm font-medium text-gray-500'>$title</p>
                                        <p class='counter text-3xl font-bold text-accent mt-1' data-target='$count'>0</p>
                                    </div>
                                    <div class='h-12 w-12 rounded-full bg-primaryLight flex items-center justify-center'>
                                        <i class='fas $icon text-primary text-xl'></i>
                                    </div>
                                </div>
                                <div class='mt-4 flex items-center'>
                                    <span class='text-sm $trendClass font-medium'>
                                        $trendIcon " . abs($trend) . "%
                                    </span>
                                    <span class='text-gray-500 text-sm ml-2'>vs last month</span>
                                </div>
                            </div>";
                            $i++;
                        }
                        ?>
                    </div>

                    <!-- Chart Section -->
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">Monthly Performance</h2>
                                <p class="text-gray-500 text-sm">Key metrics over the last 12 months</p>
                            </div>
                            <div class="flex space-x-2 mt-4 md:mt-0">
                                <button onclick="downloadChartImage()" class="flex items-center px-4 py-2 bg-accent text-white rounded-lg hover:bg-opacity-90 transition-colors">
                                    <i class="fas fa-image mr-2"></i> PNG
                                </button>
                                <button onclick="downloadChartPDF()" class="flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition-colors">
                                    <i class="fas fa-file-pdf mr-2"></i> PDF
                                </button>
                            </div>
                        </div>
                        <div class="h-80">
                            <canvas id="lineChart"></canvas>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Initialize Chart
        const ctx = document.getElementById('lineChart').getContext('2d');
        const lineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($monthsLabels) ?>,
                datasets: [
                    {
                        label: 'Clients',
                        data: <?= json_encode($clientsData) ?>,
                        borderColor: '#FF8000',
                        backgroundColor: 'rgba(255, 128, 0, 0.1)',
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#FF8000',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Bookings',
                        data: <?= json_encode($bookingsData) ?>,
                        borderColor: '#0055FF',
                        backgroundColor: 'rgba(0, 85, 255, 0.1)',
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#0055FF',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Sessions',
                        data: <?= json_encode($sessionsData) ?>,
                        borderColor: '#00AA88',
                        backgroundColor: 'rgba(0, 170, 136, 0.1)',
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#00AA88',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Photos',
                        data: <?= json_encode($photosData) ?>,
                        borderColor: '#6600CC',
                        backgroundColor: 'rgba(102, 0, 204, 0.1)',
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#6600CC',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw}`;
                            }
                        },
                        displayColors: true,
                        backgroundColor: '#22223B',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 4
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                }
            }
        });

        // Counter animation
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const update = () => {
                const target = +counter.getAttribute('data-target');
                const current = +counter.innerText;
                const increment = Math.ceil(target / 80);
                if (current < target) {
                    counter.innerText = current + increment;
                    setTimeout(update, 20);
                } else {
                    counter.innerText = target;
                }
            };
            update();
        });

        // Chart download functions
        function downloadChartImage() {
            const link = document.createElement('a');
            link.download = 'admin_trend_chart.png';
            link.href = document.getElementById('lineChart').toDataURL('image/png');
            link.click();
        }

        function downloadChartPDF() {
            const canvas = document.getElementById('lineChart');
            const imgData = canvas.toDataURL('image/jpeg', 1.0);
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF();
            pdf.text("Studio Monthly Trends", 15, 10);
            pdf.addImage(imgData, 'JPEG', 15, 20, 180, 100);
            pdf.save("studio_trend_report.pdf");
        }
    </script>
</body>
</html>