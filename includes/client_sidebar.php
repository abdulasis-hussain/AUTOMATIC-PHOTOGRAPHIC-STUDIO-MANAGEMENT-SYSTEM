<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<style>
    .client-sidebar {
        width: 250px;
        height: 100vh;
        background-color: #22223B;
        color: #F2E9E4;
        position: fixed;
        top: 0;
        left: 0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        box-sizing: border-box;
    }

    .client-sidebar .logo {
        font-size: 22px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 40px;
        color: #FF8000;
    }

    .client-sidebar nav {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .client-sidebar nav a {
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

    .client-sidebar nav a.active {
        background-color: #FF8000;
        color: #22223B;
        font-weight: 600;
    }

    .client-sidebar nav a:hover {
        background-color: #0055FF;
        color: #fff;
        transform: translateX(5px);
    }

    .client-sidebar nav a i {
        font-size: 20px;
        color: inherit;
    }

    .client-content-area {
        margin-left: 250px;
        width: calc(100% - 250px);
        min-width: 0;
        min-height: 100vh;
        box-sizing: border-box;
    }

    /* Keep main content below the fixed header */
    .client-content-area > main {
        padding-top: 7rem;
    }

    @media (max-width: 768px) {
        .client-sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .client-sidebar .logo {
            display: none;
        }

        .client-sidebar nav {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }

        .client-content-area {
            margin-left: 0;
            width: 100%;
        }
    }
</style>

<aside class="client-sidebar">
    <div class="logo">
        <h2>Client Panel</h2>
    </div>
    <nav>
        <a href="dashboard.php" class="<?= ($currentPage === 'dashboard.php') ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="booking.php" class="<?= ($currentPage === 'booking.php') ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> Booking
        </a>
        <a href="gallery.php" class="<?= ($currentPage === 'gallery.php') ? 'active' : '' ?>">
            <i class="fas fa-image"></i> Gallery
        </a>
        <a href="client_message.php" class="<?= ($currentPage === 'client_message.php') ? 'active' : '' ?>">
            <i class="fas fa-envelope-open-text"></i> Client Messages
        </a>
        <a href="Feedback.php" class="<?= ($currentPage === 'Feedback.php' || $currentPage === 'feedback.php') ? 'active' : '' ?>">
            <i class="fas fa-comment-dots"></i> Feedback &amp; Rating
        </a>
        <a href="client_logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>
