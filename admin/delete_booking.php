<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: manage_bookings.php?msg=error_no_id');
    exit;
}

$booking_id = intval($_GET['id']);

$conn->begin_transaction();

try {
    // Step 1: Get all session IDs related to this booking
    $stmt = $conn->prepare("SELECT id FROM sessions WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Step 2: For each session, delete photos and then the session
    while ($row = $result->fetch_assoc()) {
        $session_id = $row['id'];

        // Delete photos linked to this session
        $stmt_del_photos = $conn->prepare("DELETE FROM photos WHERE session_id = ?");
        $stmt_del_photos->bind_param("i", $session_id);
        $stmt_del_photos->execute();
        $stmt_del_photos->close();

        // Delete the session
        $stmt_del_session = $conn->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt_del_session->bind_param("i", $session_id);
        $stmt_del_session->execute();
        $stmt_del_session->close();
    }
    $stmt->close();

    // Step 3: Delete the booking
    $stmt_del_booking = $conn->prepare("DELETE FROM booking WHERE id = ?");
    $stmt_del_booking->bind_param("i", $booking_id);
    $stmt_del_booking->execute();
    $stmt_del_booking->close();

    $conn->commit();

    header('Location: manage_bookings.php?msg=deleted');
    exit;

} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    die("Error deleting booking: " . $e->getMessage());
}
