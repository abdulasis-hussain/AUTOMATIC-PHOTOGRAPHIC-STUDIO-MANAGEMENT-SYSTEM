<?php

/**
 * Verify password against stored value (bcrypt hash or legacy plain text).
 * On legacy match, re-hash and save so future logins use password_verify.
 */
function verify_user_password(mysqli $conn, string $table, int $userId, string $inputPassword, string $storedPassword): bool
{
    if (password_verify($inputPassword, $storedPassword)) {
        return true;
    }

    // Legacy: password stored as plain text in the database
    if ($storedPassword !== '' && hash_equals($storedPassword, $inputPassword)) {
        $newHash = password_hash($inputPassword, PASSWORD_DEFAULT);
        $allowed = ['admins' => true, 'clients' => true];
        if (!isset($allowed[$table])) {
            return false;
        }
        $stmt = $conn->prepare("UPDATE {$table} SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $newHash, $userId);
        $stmt->execute();
        $stmt->close();
        return true;
    }

    return false;
}
