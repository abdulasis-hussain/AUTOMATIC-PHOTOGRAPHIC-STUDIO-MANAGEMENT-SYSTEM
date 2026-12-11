<?php  
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard | Galol Pixels</title>

    <!-- Font Awesome Icons for Sidebar -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <style>
       /* General Sidebar Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #F2E9E4;
    color: #22223B;
    display: flex;
    flex-direction: column;
    margin-left: 250px; /* Adjusting margin to fit sidebar */
    padding-top: 60px; /* Prevent header from overlapping content */
}

/* Sidebar */
.admin-sidebar {
    width: 250px;
    height: 100vh;
    background-color: #22223B; /* Keep sidebar dark for contrast */
    color: #F2E9E4;
    position: fixed;
    top: 0;
    left: 0;
    padding: 20px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
}

.admin-sidebar .logo {
    font-size: 22px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 40px;
    color: #FF8000; /* Primary orange for logo text */
}

.nav-links {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.nav-links a {
    color: #F2E9E4;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 16px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

/* Active link background: Primary color */
.nav-links a.active {
    background-color: #FF8000;
    color: #22223B; /* Dark text on bright background */
    font-weight: 600;
}

/* Hover background: Complementary color */
.nav-links a:hover {
    background-color: #0055FF;
    color: #fff;
    transform: translateX(10px);
}

.nav-links a i {
    font-size: 20px;
    /* Icon color matches link text color */
    color: inherit;
}

    </style>

</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="logo">
            <h2>Admin Panel</h2>
        </div>
        <nav class="nav-links">
            <a href="admin_dashboard.php" class="<?= ($current_page == 'admin_dashboard.php') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="manage_users.php" class="<?= ($current_page == 'manage_users.php') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a href="manage_clients.php" class="<?= ($current_page == 'manage_clients.php') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Manage Clients
            </a>
            <a href="manage_bookings.php" class="<?= ($current_page == 'manage_bookings.php') ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i> Manage Bookings
            </a>
            <a href="manage_sessions.php" class="<?= ($current_page == 'manage_sessions.php') ? 'active' : '' ?>">
                <i class="fas fa-camera-retro"></i> Manage Sessions
            </a>
            <a href="manage_gallery.php" class="<?= ($current_page == 'manage_gallery.php') ? 'active' : '' ?>">
                <i class="fas fa-images"></i> Manage Gallery
            </a>
            <a href="admin_client_messages.php" class="<?= ($current_page == 'admin_client_messages.php') ? 'active' : '' ?>">
                <i class="fas fa-envelope-open-text"></i> Client Messages
            </a>
            <a href="manage_feedback.php" class="<?= ($current_page == 'manage_feedback.php') ? 'active' : '' ?>">
                <i class="fas fa-comments"></i> Manage Feedback
            </a>
            <a href="admin_logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

</body>
</html>
