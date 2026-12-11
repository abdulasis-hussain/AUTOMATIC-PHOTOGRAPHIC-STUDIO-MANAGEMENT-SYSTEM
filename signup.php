<?php 
require 'includes/db.php';
session_start();

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$signup_error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF token check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $signup_error = "Invalid form submission.";
    } else {
        // Collect and sanitize user input
        $name = htmlspecialchars(trim($_POST['name']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone = htmlspecialchars(trim($_POST['phone']));
        $raw_password = $_POST['password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $signup_error = "Invalid email format.";
        } elseif (strlen($raw_password) < 6) {
            $signup_error = "Password must be at least 6 characters.";
        } else {
            $password = password_hash($raw_password, PASSWORD_DEFAULT);

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO clients (name, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $password, $phone);

            if ($stmt->execute()) {
                $_SESSION['client_id'] = $stmt->insert_id;
                header("Location: client/dashboard.php");
                exit();
            } else {
                $signup_error = "Signup failed. Try using a different email.";
            }
        }
    }
}
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup - Galol Photography</title>
    <style>
        body {
            background-color: #F2E9E4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #22223B;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .signup-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 6px 30px rgba(34, 34, 59, 0.15);
            width: 100%;
            max-width: 420px;
            transition: all 0.3s ease;
        }

        .signup-container:hover {
            transform: translateY(-5px);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #FF8000; /* primary */
        }

        form input {
            width: 95%;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        form input:focus {
            border-color: #0055FF; /* complementary */
            outline: none;
        }

        button {
            width: 100%;
            background-color: #FF8000; /* primary */
            color: #F2E9E4;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #cc6600; /* darker primary for hover */
        }

        .message {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 15px;
        }

        p {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        a {
            color: #0055FF; /* complementary */
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #003fbb; /* darker complementary */
        }

        @media (max-width: 500px) {
            .signup-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Client Signup</h2>

        <?php if (!empty($signup_error)): ?>
            <div class="message"><?php echo $signup_error; ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone (e.g. 1234567890)" required pattern="\d{10,15}" title="Enter a valid phone number (10-15 digits)">
            <input type="password" name="password" placeholder="Password (min 6 characters)" required minlength="6">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="Login.php">Login</a></p>
    </div>
</body>
</html>
