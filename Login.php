
<?php
session_start();
require 'includes/db.php';
require 'includes/auth_password.php';

$error = '';
$role = ($_GET['role'] ?? $_POST['role'] ?? 'client') === 'admin' ? 'admin' : 'client';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = trim($_POST["password"] ?? '');
    $role = ($_POST['role'] ?? 'client') === 'admin' ? 'admin' : 'client';

    if ($role === 'admin') {
        $username = trim($_POST["username"] ?? '');

        if ($username === '' || $password === '') {
            $error = "Please enter your username and password.";
        } else {
            $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ? ORDER BY id ASC");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $adminResult = $stmt->get_result();

            while ($admin = $adminResult->fetch_assoc()) {
                if (verify_user_password($conn, 'admins', (int) $admin['id'], $password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    header("Location: admin/admin_dashboard.php");
                    exit;
                }
            }

            $error = "Invalid username or password.";
            $stmt->close();
        }
    } else {
        $email = trim($_POST["email"] ?? '');

        if ($email === '' || $password === '') {
            $error = "Please enter your email and password.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            $stmt = $conn->prepare("SELECT id, password FROM clients WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $clientResult = $stmt->get_result();

            if ($clientResult->num_rows === 1) {
                $client = $clientResult->fetch_assoc();
                if (verify_user_password($conn, 'clients', (int) $client['id'], $password, $client['password'])) {
                    $_SESSION['client_id'] = $client['id'];
                    header("Location: client/dashboard.php");
                    exit;
                }
                $error = "Invalid email or password.";
            } else {
                $error = "Invalid email or password.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login | Galol Photography</title>
    <style>
        body {
            background: #F2E9E4;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: #fff;
            padding: 40px 90px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
            animation: slideFade 0.5s ease;
            position: relative;
        }

        @keyframes slideFade {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            margin-bottom: 25px;
            color: #FF8000;
            text-align: center;
            font-weight: 600;
        }

        .role-tabs {
            display: flex;
            margin-bottom: 24px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .role-tabs a {
            flex: 1;
            text-align: center;
            padding: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #666;
            background: #f8f8f8;
            transition: background 0.3s, color 0.3s;
        }

        .role-tabs a.active {
            background: #FF8000;
            color: #fff;
        }

        .role-tabs a:hover:not(.active) {
            background: #eee;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
            transition: border 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #0055FF;
            outline: none;
        }

        button {
            width: 100%;
            background-color: #FF8000;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #cc6600;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        p, .links {
            text-align: center;
            font-size: 13px;
            margin-top: 20px;
            color: #666;
        }

        .links a {
            color: #0055FF;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 600;
        }

        .links a:hover {
            text-decoration: underline;
            color: #003fbb;
        }

        .client-only {
            display: <?= $role === 'client' ? 'block' : 'none' ?>;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 20px;
            }
            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login to Galol Pixels</h2>

        <div class="role-tabs">
            <a href="Login.php?role=client" class="<?= $role === 'client' ? 'active' : '' ?>">Client</a>
            <a href="Login.php?role=admin" class="<?= $role === 'admin' ? 'active' : '' ?>">Admin</a>
        </div>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="Login.php">
            <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">

            <?php if ($role === 'admin'): ?>
                <input type="text" name="username" placeholder="Enter your username" required autofocus
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <?php else: ?>
                <input type="email" name="email" placeholder="Enter your email" required autofocus
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php endif; ?>

            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>
        </form>

        <div class="links client-only">
            <a href="forgot_password.php">Forgot Password?</a> |
            <a href="signup.php">Sign Up</a>
        </div>
        <div class="links">
            <a href="index.php">Back to Home</a>
        </div>

        <p><?= $role === 'admin' ? 'Admins sign in with username and password.' : 'Clients sign in with email and password.' ?></p>
    </div>
</body>
</html>
