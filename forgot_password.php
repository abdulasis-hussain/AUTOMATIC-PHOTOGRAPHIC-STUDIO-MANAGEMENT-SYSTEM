<?php
require 'includes/db.php';
session_start();

$step = 1;
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['verify'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        $stmt = $conn->prepare("SELECT id FROM clients WHERE name = ? AND email = ?");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $_SESSION['reset_email'] = $email;
            $step = 2;
        } else {
            $error = "❌ No account found with that name and email.";
        }
        $stmt->close();
    } elseif (isset($_POST['reset_password'])) {
        $new_password = trim($_POST['password']);
        $email = $_SESSION['reset_email'] ?? '';

        if (!empty($email)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE clients SET password = ? WHERE email = ?");
            $update->bind_param("ss", $hashed_password, $email);
            if ($update->execute()) {
                $success = "✅ Password successfully updated. You can now log in.";
                unset($_SESSION['reset_email']);
                $step = 1;
            } else {
                $error = "❌ Failed to update password. Try again.";
            }
            $update->close();
        } else {
            $error = "⚠️ Session expired. Please verify again.";
            $step = 1;
        }
    }
}
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - Galol Pixals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #F2E9E4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #22223B;
        }
        .container {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            transition: all 0.3s ease-in-out;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #FF8000; /* primary */
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group input {
            width: 85%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .input-group input:focus {
            border-color: #0055FF; /* complementary */
            outline: none;
        }
        .input-group .fa {
            position: absolute;
            left: 12px;
            top: 13px;
            color: #9A8C98;
            transition: color 0.3s ease;
        }
        .input-group input:focus + .fa {
            color: #0055FF;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 13px;
            cursor: pointer;
            color: #9A8C98;
            transition: color 0.3s ease;
        }
        .toggle-password:hover {
            color: #0055FF;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #FF8000; /* primary */
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #cc6600; /* darker primary */
        }
        .message {
            text-align: center;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .error-message {
            color: red;
        }
        .success-message {
            color: green;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #0055FF; /* complementary */
            font-weight: bold;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #003fbb; /* darker complementary */
        }
        @media (max-width: 500px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Forgot Password</h2>

    <?php if (!empty($error)) echo "<p class='message error-message'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p class='message success-message'>$success</p>"; ?>

    <?php if ($step === 1): ?>
        <form method="post">
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" name="verify">Verify Identity</button>
        </form>
    <?php elseif ($step === 2): ?>
        <form method="post">
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Enter new password" required>
                <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>
            </div>
            <button type="submit" name="reset_password">Reset Password</button>
        </form>
    <?php endif; ?>

    <a href="Login.php">🔙 Back to Login</a>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.querySelector(".toggle-password");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
</script>
</body>
</html>
