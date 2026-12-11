<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to the admin login page if not logged in
   header("Location: ../Login.php?role=admin");
    exit();
}
?>
 
