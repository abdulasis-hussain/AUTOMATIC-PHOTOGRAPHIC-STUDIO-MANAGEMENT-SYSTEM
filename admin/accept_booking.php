<?php   
require '../includes/db.php';
require '../includes/check_admin_auth.php';

if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);

    // Step 1: Update booking status to 'Accepted', mark as 'Paid', and clear the note
    $stmt = $conn->prepare("UPDATE booking SET status = 'Accepted', payment_status = 'Paid', note = NULL WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->close();

    // Step 2: Check if a session already exists for this booking
    $check = $conn->prepare("SELECT id FROM sessions WHERE booking_id = ?");
    $check->bind_param("i", $booking_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $check->close();

        // Step 3: Fetch booking date and session type
        $stmt = $conn->prepare("SELECT date, session_type FROM booking WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $stmt->bind_result($session_date, $session_type);
        
        if ($stmt->fetch()) {
            $stmt->close();

            // Step 4: Insert into sessions table
            $insert = $conn->prepare("INSERT INTO sessions (booking_id, session_date, session_type, status) VALUES (?, ?, ?, 'Scheduled')");
            $insert->bind_param("iss", $booking_id, $session_date, $session_type);
            $insert->execute();
            $insert->close();
        } else {
            $stmt->close();
            // Optionally log error or notify: booking not found
        }
    } else {
        $check->close();
        // Session already exists — do nothing or log attempt
    }
}

// Redirect to manage_sessions.php
header("Location: manage_sessions.php");
exit();
?>
